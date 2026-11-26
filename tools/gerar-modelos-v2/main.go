// Command gerar-modelos-v2 gera os modelos PHP da API v2 (src/V2/Model) a partir do
// types_gen.go do SDK Go — que, por sua vez, é gerado do código da API. Assim os dois SDKs
// têm o mesmo contrato: campo ponteiro no Go = nullable no PHP, time.Time = DateTimeImmutable,
// Opt[T] (alteração parcial) = T|null|Absent.
//
// Rodar a cada mudança no contrato da v2, depois de atualizar o SDK Go:
//
//	cd tools/gerar-modelos-v2 && go run . -go ../../../interage-sdk-go/v2 -saida ../..
//
// e copiar o openapi da API para tests/V2/fixtures/openapi.json (os testes conferem os dois).
package main

import (
	"bytes"
	"flag"
	"fmt"
	"go/ast"
	"go/parser"
	"go/token"
	"os"
	"path/filepath"
	"reflect"
	"regexp"
	"sort"
	"strings"
	"unicode"
)

const (
	nsModelo = `WonitTecnologia\Interage\V2\Model`
	nsV2     = `WonitTecnologia\Interage\V2`
)

// campo é um campo JSON do modelo, já achatado (struct embutido vira campos do pai).
type campo struct {
	json      string // nome no JSON
	prop      string // nome da propriedade PHP (camelCase)
	tipo      ast.Expr
	omitempty bool
	opt       bool // Opt[T]: ausente, null ou valor
	doc       string
}

type modelo struct {
	nome   string
	doc    string
	campos []campo
}

var structs = map[string]*ast.StructType{}
var docs = map[string]string{}

func main() {
	dirGo := flag.String("go", "../../../interage-sdk-go/v2", "pasta do SDK Go v2 (com types_gen.go)")
	saida := flag.String("saida", "../..", "raiz do SDK PHP")
	flag.Parse()

	fset := token.NewFileSet()
	f, err := parser.ParseFile(fset, filepath.Join(*dirGo, "types_gen.go"), nil, parser.ParseComments)
	if err != nil {
		falhar("ler types_gen.go: %v", err)
	}
	var nomes []string
	for _, d := range f.Decls {
		g, ok := d.(*ast.GenDecl)
		if !ok || g.Tok != token.TYPE {
			continue
		}
		for _, s := range g.Specs {
			ts := s.(*ast.TypeSpec)
			st, ok := ts.Type.(*ast.StructType)
			if !ok {
				continue // Action, ErrorCode: strings
			}
			structs[ts.Name.Name] = st
			docs[ts.Name.Name] = textoDoc(g.Doc)
			nomes = append(nomes, ts.Name.Name)
		}
	}
	sort.Strings(nomes)

	dirModelo := filepath.Join(*saida, "src", "V2", "Model")
	if err := os.MkdirAll(dirModelo, 0o755); err != nil {
		falhar("%v", err)
	}
	antigos, _ := filepath.Glob(filepath.Join(dirModelo, "*.php"))
	for _, a := range antigos {
		_ = os.Remove(a)
	}

	registro := map[string][]string{}
	for _, nome := range nomes {
		m := modelo{nome: nome, doc: docs[nome], campos: camposDe(structs[nome])}
		escrever(filepath.Join(dirModelo, nome+".php"), gerarClasse(m))
		for _, c := range m.campos {
			registro[nome] = append(registro[nome], c.json)
		}
	}
	escrever(filepath.Join(*saida, "tests", "V2", "Generated", "model_fields.php"), gerarRegistro(nomes, registro))
	fmt.Printf("%d modelos gerados em %s\n", len(nomes), dirModelo)
}

func camposDe(st *ast.StructType) []campo {
	var out []campo
	for _, f := range st.Fields.List {
		if len(f.Names) == 0 { // embutido: os campos vão para o pai, na mesma posição
			id, ok := f.Type.(*ast.Ident)
			if !ok || structs[id.Name] == nil {
				falhar("campo embutido não suportado: %T", f.Type)
			}
			out = append(out, camposDe(structs[id.Name])...)
			continue
		}
		if f.Tag == nil {
			continue
		}
		tag := reflect.StructTag(strings.Trim(f.Tag.Value, "`")).Get("json")
		partes := strings.Split(tag, ",")
		if partes[0] == "" || partes[0] == "-" {
			continue
		}
		c := campo{json: partes[0], prop: camel(partes[0]), tipo: f.Type, doc: textoDoc(f.Doc)}
		if t := textoDoc(f.Comment); t != "" {
			c.doc = strings.TrimSpace(strings.TrimSpace(c.doc + " " + t))
		}
		for _, o := range partes[1:] {
			if o == "omitempty" || o == "omitzero" {
				c.omitempty = true
			}
		}
		if idx, ok := f.Type.(*ast.IndexExpr); ok {
			if id, ok := idx.X.(*ast.Ident); ok && id.Name == "Opt" {
				c.opt = true
				c.tipo = idx.Index
			}
		}
		// Um campo do embutido pode ser redeclarado no pai (o JSON usa o do pai).
		substituido := false
		for i := range out {
			if out[i].json == c.json {
				out[i] = c
				substituido = true
			}
		}
		if !substituido {
			out = append(out, c)
		}
	}
	return out
}

// ── Tipos ────────────────────────────────────────────────────────────────────

type tipoPHP struct {
	declarado string // tipo na assinatura (sem o ?)
	phpdoc    string // tipo no PHPDoc
	nullable  bool
}

func tipoDe(e ast.Expr) tipoPHP {
	switch t := e.(type) {
	case *ast.StarExpr:
		in := tipoDe(t.X)
		in.nullable = true
		return in
	case *ast.Ident:
		switch t.Name {
		case "string", "Action", "ErrorCode":
			return tipoPHP{declarado: "string", phpdoc: "string"}
		case "int", "int32", "int64":
			return tipoPHP{declarado: "int", phpdoc: "int"}
		case "float64", "float32":
			return tipoPHP{declarado: "float", phpdoc: "float"}
		case "bool":
			return tipoPHP{declarado: "bool", phpdoc: "bool"}
		case "any":
			return tipoPHP{declarado: "mixed", phpdoc: "mixed"}
		}
		if structs[t.Name] != nil {
			return tipoPHP{declarado: t.Name, phpdoc: t.Name}
		}
		falhar("tipo desconhecido: %s", t.Name)
	case *ast.SelectorExpr:
		switch t.Sel.Name {
		case "Time":
			return tipoPHP{declarado: `\DateTimeImmutable`, phpdoc: `\DateTimeImmutable`}
		case "RawMessage":
			return tipoPHP{declarado: "mixed", phpdoc: "mixed"}
		}
	case *ast.ArrayType:
		in := tipoDe(t.Elt)
		return tipoPHP{declarado: "array", phpdoc: "list<" + in.phpdoc + ">"}
	case *ast.MapType:
		in := tipoDe(t.Value)
		return tipoPHP{declarado: "array", phpdoc: "array<string, " + in.phpdoc + ">"}
	case *ast.InterfaceType:
		return tipoPHP{declarado: "mixed", phpdoc: "mixed"}
	}
	falhar("tipo não suportado: %T", e)
	return tipoPHP{}
}

// ehPedido diz se o tipo é corpo de requisição (CallRequest, ContactCreate, ContactUpdate,
// ContactIdentityInput, CampaignCreateRequestTemplate...). ExtensionCreated é resposta.
func ehPedido(nome string) bool {
	return rePedido.MatchString(nome)
}

var rePedido = regexp.MustCompile(`(Request|Create|Update|Input)([A-Z]|$)`)

// assinatura é o tipo do parâmetro do construtor e se ele tem padrão (e qual). Nos pedidos, o
// padrão de string, número e bool é o valor zero e o de lista/mapa é null — o mesmo corpo que o
// SDK Go manda com o campo não preenchido.
func assinatura(c campo, pedido bool) (tipo, padrao string) {
	t := tipoDe(c.tipo)
	if pedido && !c.opt && !c.omitempty && !t.nullable {
		switch t.declarado {
		case "string":
			return "string", "''"
		case "int":
			return "int", "0"
		case "float":
			return "float", "0.0"
		case "bool":
			return "bool", "false"
		case "array":
			return "?array", "null"
		}
	}
	switch {
	case c.opt:
		if t.declarado == "mixed" {
			return "mixed", "Absent::Field"
		}
		return t.declarado + "|Absent|null", "Absent::Field"
	case t.declarado == "mixed":
		return "mixed", "null"
	case t.nullable || c.omitempty:
		return "?" + t.declarado, "null"
	}
	return t.declarado, ""
}

// ── Leitura (fromArray) ──────────────────────────────────────────────────────

func leitura(c campo) string {
	k := fmt.Sprintf("'%s'", c.json)
	return ler(c.tipo, "$data", k, c.omitempty)
}

func ler(e ast.Expr, d, k string, omitempty bool) string {
	nullable := omitempty
	if s, ok := e.(*ast.StarExpr); ok {
		nullable = true
		e = s.X
	}
	switch t := e.(type) {
	case *ast.Ident:
		switch t.Name {
		case "string", "Action", "ErrorCode":
			return fn("string", nullable, d, k)
		case "int", "int32", "int64":
			return fn("int", nullable, d, k)
		case "float64", "float32":
			return fn("float", nullable, d, k)
		case "bool":
			return fn("bool", nullable, d, k)
		case "any":
			return fmt.Sprintf("%s[%s] ?? null", d, k)
		}
		if nullable {
			return fmt.Sprintf("Data::nullableObject(%s, %s, %s::fromArray(...))", d, k, t.Name)
		}
		return fmt.Sprintf("%s::fromArray(Data::object(%s, %s))", t.Name, d, k)
	case *ast.SelectorExpr:
		if t.Sel.Name == "Time" {
			return fn("date", nullable, d, k)
		}
		return fmt.Sprintf("%s[%s] ?? null", d, k)
	case *ast.ArrayType:
		return listaOuMapa("list", t.Elt, d, k, nullable)
	case *ast.MapType:
		return listaOuMapa("map", t.Value, d, k, nullable)
	case *ast.InterfaceType:
		return fmt.Sprintf("%s[%s] ?? null", d, k)
	}
	falhar("leitura não suportada: %T", e)
	return ""
}

func fn(nome string, nullable bool, d, k string) string {
	if nullable {
		nome = "nullable" + strings.ToUpper(nome[:1]) + nome[1:]
	}
	return fmt.Sprintf("Data::%s(%s, %s)", nome, d, k)
}

// listaOuMapa lê []T ou map[string]T. Ausente vira [] (ou null, quando o campo é nullable).
func listaOuMapa(tipo string, elt ast.Expr, d, k string, nullable bool) string {
	conv := ""
	if id, ok := elt.(*ast.Ident); ok && structs[id.Name] != nil {
		conv = id.Name + "::fromArray(...)"
	} else if s, ok := elt.(*ast.SelectorExpr); ok && s.Sel.Name == "Time" {
		conv = "Data::toDate(...)"
	}
	args := d + ", " + k
	if conv != "" {
		args += ", " + conv
	}
	if nullable {
		return fmt.Sprintf("Data::nullable%s(%s)", strings.ToUpper(tipo[:1])+tipo[1:], args)
	}
	return fmt.Sprintf("Data::%s(%s)", tipo, args)
}

// ── Escrita (toArray) ────────────────────────────────────────────────────────

func escrita(c campo) string {
	v := "$this->" + c.prop
	return valorJSON(c.tipo, v)
}

func valorJSON(e ast.Expr, v string) string {
	if s, ok := e.(*ast.StarExpr); ok {
		in := valorJSON(s.X, v)
		if in == v {
			return v
		}
		return fmt.Sprintf("%s === null ? null : %s", v, in)
	}
	switch t := e.(type) {
	case *ast.Ident:
		if structs[t.Name] != nil {
			return v + "->toArray()"
		}
		return v
	case *ast.SelectorExpr:
		if t.Sel.Name == "Time" {
			return v + "->format(\\DATE_RFC3339)"
		}
		return v
	case *ast.ArrayType:
		if id, ok := t.Elt.(*ast.Ident); ok && structs[id.Name] != nil {
			return fmt.Sprintf("array_map(static fn (%s $i): array => $i->toArray(), %s)", id.Name, v)
		}
		return v
	case *ast.MapType:
		return "(object) " + v // {} mesmo vazio
	}
	return v
}

// ── Classe ───────────────────────────────────────────────────────────────────

func gerarClasse(m modelo) []byte {
	var b bytes.Buffer
	w := func(format string, a ...any) { fmt.Fprintf(&b, format, a...) }

	w("<?php\n\n// Gerado por tools/gerar-modelos-v2 a partir do SDK Go. NÃO EDITE.\n\ndeclare(strict_types=1);\n\nnamespace %s;\n\n", nsModelo)
	usaAbsent := false
	for _, c := range m.campos {
		if c.opt {
			usaAbsent = true
		}
	}
	if usaAbsent {
		w("use %s\\Absent;\n", nsV2)
	}
	w("use %s\\Internal\\Data;\n\n", nsV2)

	w("/**\n")
	for _, l := range quebrar(m.doc) {
		w(" * %s\n", l)
	}
	w(" */\nfinal class %s\n{\n", m.nome)

	// Construtor: obrigatórios primeiro, opcionais (com padrão) depois.
	pedido := ehPedido(m.nome)
	ordem := make([]campo, 0, len(m.campos))
	for _, c := range m.campos {
		if _, p := assinatura(c, pedido); p == "" {
			ordem = append(ordem, c)
		}
	}
	for _, c := range m.campos {
		if _, p := assinatura(c, pedido); p != "" {
			ordem = append(ordem, c)
		}
	}

	var params []string
	for _, c := range ordem {
		t := tipoDe(c.tipo)
		d := t.phpdoc
		switch {
		case c.opt:
			d += "|null|Absent"
		case t.declarado == "mixed":
		case t.nullable || c.omitempty:
			d += "|null"
		case pedido && t.declarado == "array":
			d += "|null"
		}
		linha := fmt.Sprintf("%s $%s", d, c.prop)
		if c.doc != "" {
			linha += " " + umaLinha(c.doc)
		}
		params = append(params, linha)
	}
	w("    /**\n")
	for _, p := range params {
		w("     * @param %s\n", p)
	}
	w("     */\n    public function __construct(\n")
	for _, c := range ordem {
		tipo, padrao := assinatura(c, pedido)
		if padrao != "" {
			w("        public readonly %s $%s = %s,\n", tipo, c.prop, padrao)
		} else {
			w("        public readonly %s $%s,\n", tipo, c.prop)
		}
	}
	w("    ) {\n    }\n\n")

	// fromArray: argumentos nomeados, na ordem do construtor.
	w("    /**\n     * @internal Monta o modelo a partir da resposta da API.\n     * @param array<mixed> $data\n     */\n")
	w("    public static function fromArray(array $data): self\n    {\n        return new self(\n")
	for _, c := range ordem {
		if c.opt {
			w("            %s: array_key_exists('%s', $data) ? %s : Absent::Field,\n", c.prop, c.json, leitura(campo{json: c.json, tipo: &ast.StarExpr{X: c.tipo}}))
			continue
		}
		w("            %s: %s,\n", c.prop, leitura(c))
	}
	w("        );\n    }\n\n")

	// toArray: o corpo JSON, com as regras do encoding/json (omitempty, Opt).
	w("    /**\n     * O objeto no formato JSON da API (campo ausente não vai).\n     * @return array<string, mixed>\n     */\n")
	w("    public function toArray(): array\n    {\n        $out = [];\n")
	for _, c := range m.campos {
		v := "$this->" + c.prop
		switch {
		case c.opt:
			w("        if (!%s instanceof Absent) {\n            $out['%s'] = %s;\n        }\n", v, c.json, valorJSONNullable(c.tipo, v))
		case c.omitempty:
			w("        if (!Data::empty(%s)) {\n            $out['%s'] = %s;\n        }\n", v, c.json, valorJSONNullable(c.tipo, v))
		case pedido && tipoDe(c.tipo).declarado == "array":
			w("        $out['%s'] = %s;\n", c.json, valorJSONNullable(c.tipo, v))
		default:
			w("        $out['%s'] = %s;\n", c.json, escrita(c))
		}
	}
	w("        return $out;\n    }\n}\n")
	return b.Bytes()
}

// valorJSONNullable converte o valor que pode ser null (Opt ou omitempty).
func valorJSONNullable(e ast.Expr, v string) string {
	if s, ok := e.(*ast.StarExpr); ok {
		e = s.X
	}
	in := valorJSON(e, v)
	if in == v {
		return v
	}
	return fmt.Sprintf("%s === null ? null : %s", v, in)
}

func gerarRegistro(nomes []string, reg map[string][]string) []byte {
	var b bytes.Buffer
	b.WriteString("<?php\n\n// Gerado por tools/gerar-modelos-v2. NÃO EDITE.\n// Campos JSON de cada modelo, conferidos contra o openapi.json da v2.\n\ndeclare(strict_types=1);\n\nreturn [\n")
	for _, n := range nomes {
		fmt.Fprintf(&b, "    '%s' => [", n)
		for i, c := range reg[n] {
			if i > 0 {
				b.WriteString(", ")
			}
			fmt.Fprintf(&b, "'%s'", c)
		}
		b.WriteString("],\n")
	}
	b.WriteString("];\n")
	return b.Bytes()
}

// ── Utilitários ──────────────────────────────────────────────────────────────

func camel(s string) string {
	partes := strings.Split(s, "_")
	for i := 1; i < len(partes); i++ {
		if partes[i] != "" {
			r := []rune(partes[i])
			r[0] = unicode.ToUpper(r[0])
			partes[i] = string(r)
		}
	}
	return strings.Join(partes, "")
}

func textoDoc(g *ast.CommentGroup) string {
	if g == nil {
		return ""
	}
	return strings.TrimSpace(g.Text())
}

func umaLinha(s string) string {
	return strings.ReplaceAll(strings.Join(strings.Fields(s), " "), "*/", "* /")
}

// quebrar devolve o texto em linhas de até 95 colunas, mantendo os parágrafos.
func quebrar(s string) []string {
	s = strings.ReplaceAll(s, "*/", "* /")
	var out []string
	for i, par := range strings.Split(s, "\n\n") {
		if i > 0 {
			out = append(out, "")
		}
		linha := ""
		for _, p := range strings.Fields(par) {
			if linha != "" && len(linha)+1+len(p) > 95 {
				out = append(out, linha)
				linha = p
				continue
			}
			if linha != "" {
				linha += " "
			}
			linha += p
		}
		if linha != "" {
			out = append(out, linha)
		}
	}
	if len(out) == 0 {
		out = []string{""}
	}
	return out
}

func escrever(caminho string, conteudo []byte) {
	if err := os.MkdirAll(filepath.Dir(caminho), 0o755); err != nil {
		falhar("%v", err)
	}
	if err := os.WriteFile(caminho, conteudo, 0o644); err != nil {
		falhar("escrever %s: %v", caminho, err)
	}
}

func falhar(format string, a ...any) {
	fmt.Fprintf(os.Stderr, "gerar-modelos-v2: "+format+"\n", a...)
	os.Exit(1)
}
