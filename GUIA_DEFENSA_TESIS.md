# Guía de Defensa de Tesis: Sistema de Detección de Pérdida Ósea Dental

Esta guía resume los aspectos técnicos, lenguajes, modelos y conceptos teóricos aplicados en tu proyecto para preparar tu defensa de tesis.

---

## 1. Tecnologías y Lenguajes Utilizados

### **Desarrollo Web (Frontend y Backend)**
*   **Lenguajes:**
    *   **PHP (7.x/8.x):** Utilizado para la lógica del servidor, gestión de sesiones y conexión a la base de datos (MySQL). Es el núcleo del sistema web.
    *   **HTML5 & CSS3:** Estructura y diseño. Se utilizaron **Flexbox** y **Grid** para diseños responsivos, junto con variables CSS para el tema moderno (oscuro/claro).
    *   **JavaScript (ES6+):** Lógica del lado del cliente. Manejo del DOM, peticiones asíncronas (`fetch` API) para comunicarse con el servidor Python y el Chatbot.
    *   **SQL:** Consultas para gestionar pacientes, radiografías y diagnósticos.

### **Inteligencia Artificial y Procesamiento de Imágenes**
*   **Lenguajes:**
    *   **Python (3.8+):** El estándar de facto para IA.
*   **Librerías Principales:**
    *   **Detectron2:** Framework de visión por computadora de Facebook AI Research (FAIR) utilizado para la detección y segmentación de dientes.
    *   **FastAPI:** Framework moderno y rápido para crear la API que sirve el modelo de IA. Permite que el PHP se comunique con el Python.
    *   **OpenCV (cv2):** Procesamiento de imágenes clásico. Se usa para pre-procesamiento (CLAHE, escala de grises) y post-procesamiento (dibujar cajas, detectar bordes CEJ/Cresta).
    *   **NumPy:** Operaciones matemáticas matriciales eficientes.
    *   **PyNgrok:** Para exponer el servidor local de Colab a internet y que tu web pueda consultarlo.

### **Integración de LLM (Chatbot)**
*   **Google Gemini 2.0 Flash:** Modelo de lenguaje utilizado para el asistente clínico.
*   **Técnica:** **RAG (Retrieval-Augmented Generation) simplificado**. En `chatbot.php`, extraes todos los datos de la BD (pacientes, diagnósticos) e "inyectas" esa información en el prompt del sistema antes de enviar la pregunta. Esto le da "memoria" al bot sobre tu base de datos específica.

---

## 2. Conceptos de Programación Aplicados

1.  **Arquitectura Cliente-Servidor & Microservicios (Básico):**
    *   Tu sistema web (PHP) actúa como cliente que consume un servicio externo (la API de Python). Esto desacopla la lógica web pesada del procesamiento de IA.
2.  **API RESTful:**
    *   La comunicación entre PHP y Python se hace vía HTTP (`POST /predict`). Envías una imagen, recibes una respuesta (imagen procesada o JSON).
3.  **Programación Asíncrona:**
    *   En Python (`async def predict`) para manejar concurrencia.
    *   En JS para que la interfaz no se congele mientras espera la respuesta de la IA.
4.  **Procesamiento Digital de Imágenes (PDI):**
    *   **CLAHE:** Mejora el contraste local para ver mejor los detalles óseos.
    *   **Gradientes (Sobel) y Canny:** Algoritmos matemáticos para detectar cambios bruscos de intensidad (bordes), fundamentales para encontrar la unión cemento-esmalte (CEJ) y la cresta ósea.
5.  **Inyección de Contexto (Prompt Engineering):**
    *   Diseño cuidadoso de las instrucciones al modelo Gemini para que actúe como "experto periodoncista" y respete reglas de seguridad médica.

---

## 3. El Modelo: Detectron2 (Explicación a Profundidad)

**¿Qué es?**
Detectron2 es un sistema de software modular de última generación para la detección de objetos y segmentación semántica. Implementa algoritmos como Mask R-CNN.

**Arquitectura Utilizada: Mask R-CNN**
Es una red neuronal "de dos etapas" (Two-stage detector):

1.  **Backbone (Columna Vertebral) - ResNet+FPN:**
    *   **ResNet (Residual Network):** Una red neuronal profunda convolucional (CNN) que extrae "características" de la imagen (bordes, texturas, formas) a diferentes niveles de abstracción.
    *   **FPN (Feature Pyramid Network):** Ayuda a detectar objetos a diferentes escalas (dientes grandes o pequeños) combinando características de bajo y alto nivel.

2.  **Region Proposal Network (RPN):**
    *   Escanea las características y propone miles de "cajas" donde *posiblemente* hay un objeto (diente). Asigna un puntaje de "objetidad" (objectness score).

3.  **ROI Head (Region of Interest Head):**
    *   Toma las mejores propuestas del RPN.
    *   **ROI Align:** Extrae los datos exactos de esa región pequeña.
    *   **Clasificador:** Decide qué objeto es (Ej: "Diente").
    *   **Regressor:** Ajusta finamente las coordenadas de la caja (bounding box).
    *   **Mask Head:** Genera una "máscara" pixel por pixel de la forma exacta del diente.

**¿Por qué Detectron2 y no YOLO?**
YOLO (You Only Look Once) es más rápido (una etapa), pero Mask R-CNN (Detectron2) suele ser **más preciso** para la segmentación de instancias, lo cual es crítico en medicina para delimitar exactamente dónde empieza y termina un diente.

---

## 4. ¿Cómo funcionan los Modelos de IA? (Fundamentos)

Si te preguntan "¿Cómo aprende el modelo?", esta es la explicación técnica simplificada:

1.  **Red Neuronal Convolucional (CNN):**
    *   Inspirada en la corteza visual humana. En lugar de ver píxeles individuales, usa **Filtros (Kernels)** que recorren la imagen buscando patrones (líneas verticales, curvas, etc.).

2.  **Entrenamiento (Training):**
    *   Le mostramos miles de radiografías con los dientes marcados manualmente (**Ground Truth**).
    *   **Forward Propagation:** La red intenta adivinar dónde están los dientes.
    *   **Loss Function (Función de Pérdida):** Calcula el error entre la adivinanza y la realidad (Ej: dijo que el diente estaba en pixel 100, pero estaba en el 105. Error = 5).
    *   **Backpropagation & Gradiente Descendente:** La matemática mágica. La red usa el cálculo (derivadas) para ajustar sus millones de **Pesos (Weights)** y reducir ese error mínimamente. Esto se repite millones de veces hasta que el error es bajo.

3.  **Inferencia:**
    *   Es lo que hace tu sistema en vivo. La red ya no aprende, solo aplica los pesos congelados para predecir sobre una imagen nueva que nunca ha visto.

---

## 5. Preguntas y Respuestas para la Defensa

**P: ¿Por qué usaste Python para la IA y PHP para la web?**
*   **R:** "Python es el estándar en Data Science y tiene las mejores librerías de IA (Detectron2, PyTorch). PHP es robusto y eficiente para el desarrollo web rápido y manejo de bases de datos. Usar ambos mediante una API permite aprovechar lo mejor de ambos mundos."

**P: ¿Cómo calcula el sistema la pérdida ósea?**
*   **R:** "El sistema usa un algoritmo híbrido. Primero, Detectron2 localiza el diente. Luego, algoritmos de visión clásica (OpenCV) analizan el perfil de intensidad dentro de esa caja para encontrar dos puntos clave: la Unión Cemento-Esmalte (CEJ) y la Cresta Ósea. La distancia en píxeles entre estos dos puntos determina la pérdida ósea. Se aplica una validación anatómica para descartar falsos positivos."

**P: ¿Qué precisión tiene el modelo?**
*   **R:** "El modelo se evalúa mediante métricas como AP (Average Precision) e IoU (Intersection over Union). En las pruebas, el modelo de dientes logra detectar correctamente la mayoría de piezas, aunque la precisión del cálculo milimétrico depende de la calidad de la radiografía y el preprocesamiento de contraste (CLAHE)."

**P: ¿El Chatbot aprende de los pacientes?**
*   **R:** "El chatbot utiliza la arquitectura RAG. No se 're-entrena' con cada paciente. En su lugar, el sistema extrae la información actual de la base de datos SQL y se la inserta dinámicamente en el prompt antes de cada respuesta. Esto garantiza que siempre tenga los datos más actualizados sin riesgo de alucinaciones por datos obsoletos."

**P: ¿Qué dificultades encontraste?**
*   **R:** "El principal desafío fue la variabilidad en las radiografías (brillo, contraste). Lo solucioné implementando CLAHE para normalizar las imágenes antes de pasarlas al modelo. También, ajustar los umbrales de detección de bordes para diferenciar hueso de diente."

**P: ¿Es escalable?**
*   **R:** "Sí. Gracias a Docker (conceptualmente) o la separación de servicios, el módulo de IA podría estar en un servidor con GPU potente, mientras que la web ligera corre en cualquier hosting estándar."
