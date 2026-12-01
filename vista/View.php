<?php

class View {
    protected string $initials;
    protected string $date;
    protected string $version;
    protected string $bs_css;
    protected string $bs_js;

    function __construct() {

        $this->initials = 'AH';
        $this->date = '2026/12/01';
        $this->version = '0.0.2';
        $this->bs_css = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css";
        $this->bs_js = "https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js";
    }
    
    function htmlStart(string $lang) : string {
        return "<html lang='$lang'>";
    }

    function htmlEnd() : string {
        return "
</html>";
    }

    function head(string $title) : string {
        return "
    <head>
        <meta http-equiv=\"Content-Type\" content=\"text/html;\" charset=\"utf-8\">
        <link href=\"{$this->bs_css}\" rel=\"stylesheet\">
        <title>{$title}</title>
    </head>
        ";
    }

    function bodyStart() : string {
        return "
    <body>";
    }

    function bodyEnd() : string {
        return "
        <script src=\"{$this->bs_js}\"></script>
    </body>";
    }

    function header(string $title) : string {
        return "
        <header class=\"d-flex justify-content-center py-3\">
            <h1>$title</h1>
        ";
        
    }

    function headerEnd() {
        return "
        </header>";
    }

    function mainStart(string $class='') : string {
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
        <main{$realClass}>";
    }

    function mainEnd() : string {
        return "
        </main>";
    }

    function divStart(string $content='', string $class='') : string {
        $realClass = (!empty($class)) ? " class='$class'" : '';
        return "
            <div{$realClass}>
            $content
            ";
    }

    function divEnd() : string {
        return "
            </div>";
        
    }

    function formStart() : string {
        return "
            <form>";
    }

    function formEnd() : string {
        return "
            </form>";
    }

    function input(string $name, string $type = "text") {
            return "<input type = '{$type}' name = '{$name}' value = '{$name}'>";
    }

    function select(array $data_as_key_value, string $name) : string {
        $phtml = "
                <select name='$name' class='form-select w-auto'>";
        foreach($data_as_key_value as $k => $v) {
        $phtml .= "
                    <option value='$k'>$v</option>";

        }
        $phtml .= "
                </select>";
        return $phtml;
    }

    function actionButton(string $label, string $actionName) : string {
        return "
                <button class='btn btn-outline-danger' type='submit' name='action' value='$actionName'>$label</button>";
    }

    public function actionHref(string $text, string $actionName) : string {
        $href = "index.php?action={$actionName}";
        return $this->href($text, $href);
    }

    function infoBox(array $info, string $title="Info") : string {
        $phtml = "
            <table class='table table-striped'>
                <thead>
                    <tr>
                        <th>$title</th>
                    </tr>
                </thead>
                <tbody>";
            foreach($info as $i) {
                if(!is_string($i) && !is_numeric($i)) {
                    $i = '';
                }
                $phtml .= "
                    <tr>
                        <td>$i</td>
                    </tr>";
            }
        $phtml .= "
                </tbody>
            </table>";
        return $phtml;
    }

    public function href(string $text, string $href, string $class='link') : string {
        if(empty($href)) {
            $href = $text;
        }
        $phtml = "<a";
        if(!empty($class)) {
            $phtml .= " class='$class'";
        }
        $phtml .= " href=\"$href\">{$text}</a>";
        return $phtml;
    }

    public function navStart(string $class = ''){
        return !empty($class) ? "<nav class = {$class}>" : "<nav>";
    }

    public function navEnd(){
        return "</nav>";
    }

    function footer() : string {
        return "
        <div class=\"b-example-divider\"></div>
        <footer class=\"d-flex flex-wrap justify-content-center align-items-center py-3 my-4 border-top\">
            <span class=\"text-muted\">{$this->initials} {$this->date} Version {$this->version}</span>
        </footer>";
    }
}