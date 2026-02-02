# Whatsapp-troleo: Herramienta de Automatización de Mensajes de WhatsApp

Este repositorio contiene una herramienta de automatización diseñada para interactuar con WhatsApp, específicamente para enviar mensajes de forma automatizada, lo que se describe como "troleo". El proyecto incluye un script de Python y un archivo de texto con el contenido para estas interacciones.

## Contenido del Repositorio

*   **`spammearwhats.py`**: El script principal de Python, encargado de la lógica de automatización para enviar mensajes a través de WhatsApp.
*   **`Troleo Whats.txt`**: Un archivo de texto que probablemente contiene los mensajes predefinidos o las instrucciones para el contenido del "troleo" a ser enviado por el script.

## Propósito

El objetivo de esta herramienta es:

*   Automatizar el envío de mensajes repetitivos o predefinidos en WhatsApp.
*   Proporcionar una forma de interactuar automáticamente con contactos o grupos.

**Nota:** El uso de herramientas de automatización en plataformas como WhatsApp debe realizarse con responsabilidad y respetando las políticas de uso de la plataforma, así como la privacidad y el consentimiento de los destinatarios. El "troleo" puede ser visto como molesto o intrusivo si no se usa de forma consensuada.

## Funcionamiento (Hipótesis)

El script de Python `spammearwhats.py` probablemente utiliza alguna biblioteca para interactuar con la interfaz web de WhatsApp (WhatsApp Web) o una API, para enviar los mensajes definidos en `Troleo Whats.txt`.

## Uso

Para usar esta herramienta:

1.  **Clonar el repositorio:**
    ```bash
    git clone https://github.com/ieharo1/Whatsapp-troleo.git
    cd Whatsapp-troleo
    ```
2.  **Instalar dependencias de Python:**
    ```bash
    pip install selenium  # o cualquier otra biblioteca que el script use (como pyautogui, etc.)
    ```
3.  **Configurar el archivo `Troleo Whats.txt`**: Edita este archivo con los mensajes que deseas enviar.
4.  **Ejecutar el script:**
    ```bash
    python spammearwhats.py
    ```
    Es posible que necesites tener un navegador web abierto y haber iniciado sesión en WhatsApp Web.

## Requisitos

*   Python.
*   Un navegador web (Chrome, Firefox, etc.) con el driver correspondiente (ChromeDriver, GeckoDriver, etc.) si usa Selenium.
*   WhatsApp Web iniciado en el navegador.

## 🧑‍💻 Autor

Isaac Haro Ingeniero en Sistemas · Full Stack · Automatización · Data

## 📄 Licencia

MIT — contribuciones bienvenidas 🚀
