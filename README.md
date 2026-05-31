# 🚀 Preparación para "Build with AI" - Unidad 4

Este repositorio contiene la práctica de integración de estructuras de control, formularios, objetos de servidor y programación orientada a objetos (POO), aplicados a la preparación para la gira "Build with AI" de Google.

## 📚 Conceptos Clave

### 1. Diferencia técnica: Lógica de servidor (API de Base de Datos vs API de IA)
* **API de Base de Datos:** Su lógica es **determinista** y estructurada (CRUD: Crear, Leer, Actualizar, Borrar). El servidor solicita un dato específico mediante consultas exactas (ej. SQL) y recibe respuestas predecibles y estructuradas (JSON/XML) casi de manera instantánea.
* **API de IA (Gemini):** Su lógica es **probabilística** y conversacional. En lugar de consultas estructuradas, se envían *prompts* (texto natural). El servidor debe manejar tiempos de espera más largos (latencia de generación), gestionar el límite de *tokens* (longitud del texto) y procesar respuestas que no siempre tienen el mismo formato exacto.

### 2. Seguridad: Protección de la API Key
Exponer una API Key de Google (o cualquier servicio) en el código *frontend* (HTML/JavaScript en el navegador) permite que cualquier usuario o bot la extraiga inspeccionando el código fuente. Esto puede derivar en robos de cuota, cobros inesperados y acceso a proyectos privados. 
**El rol del backend:** El servidor (*backend*) actúa como un intermediario seguro. Guarda la API Key en variables de entorno ocultas. El *frontend* hace la petición al *backend*, y solo este último se comunica con Google AI, manteniendo la credencial completamente invisible para el usuario final.

### 3. Google AI Studio
Es un entorno de desarrollo basado en navegador (IDE web) proporcionado por Google. Sirve para prototipar, probar y ajustar *prompts* de manera visual con los modelos Gemini antes de escribir código. En el flujo de desarrollo, permite generar rápidamente las instrucciones (system instructions), probar la temperatura de las respuestas y exportar automáticamente el código base (en Node.js, Python, cURL, etc.) para integrarlo al *backend*.