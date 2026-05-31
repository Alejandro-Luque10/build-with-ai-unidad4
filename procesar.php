<?php
// 4.5 Programación Orientada a Objetos: Clase AIRequestHandler
class AIRequestHandler {
    private $rawText;
    private $sanitizedText;
    private $wordCount;

    public function __construct($text) {
        $this->rawText = $text;
        $this->sanitize();
        $this->calculateWordCount();
    }

    // Método para "sanitizar" y limpiar caracteres especiales
    private function sanitize() {
        // Elimina etiquetas HTML y caracteres especiales que puedan inyectar código
        $cleanText = strip_tags($this->rawText);
        $this->sanitizedText = htmlspecialchars($cleanText, ENT_QUOTES, 'UTF-8');
    }

    // Método para contar palabras
    private function calculateWordCount() {
        // str_word_count cuenta las palabras del string sanitizado
        $this->wordCount = str_word_count($this->sanitizedText);
    }

    public function getWordCount() {
        return $this->wordCount;
    }

    public function getEncapsulatedData() {
        return [
            "status" => "ready",
            "model" => "gemini-1.5-flash",
            "prompt" => $this->sanitizedText
        ];
    }
}

// 4.1 y 4.2 Lógica del Servidor y Estructuras de control
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    
    // Verificamos que la variable exista
    if (isset($_POST['propuesta'])) {
        $textoUsuario = $_POST['propuesta'];

        // Instanciamos nuestro objeto de servidor (4.5)
        $aiRequest = new AIRequestHandler($textoUsuario);
        $cantidadPalabras = $aiRequest->getWordCount();

        // Estructura de control para validar la extensión lógica
        if ($cantidadPalabras >= 10) {
            // 4.4 Respuesta exitosa
            $datosListos = $aiRequest->getEncapsulatedData();
            echo "<h3>✅ Éxito: Listos para Gemini API</h3>";
            echo "<p>Tu propuesta tiene " . $cantidadPalabras . " palabras y ha sido sanitizada correctamente.</p>";
            echo "<pre>Objeto a enviar: " . print_r($datosListos, true) . "</pre>";
        } else {
            // 4.4 Respuesta de error
            echo "<h3>❌ Error de validación</h3>";
            echo "<p>Tu propuesta solo tiene " . $cantidadPalabras . " palabras. El mínimo requerido es 10.</p>";
            echo "<a href='index.html'>Volver a intentar</a>";
        }
    } else {
        echo "<p>No se recibieron datos.</p>";
    }
} else {
    // Si acceden por GET en lugar de POST
    header("Location: index.html");
    exit();
}
?>