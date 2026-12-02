# 🧪 Ejemplos de Preguntas para Probar el Chatbot

## 📝 Instrucciones
Copia y pega estas preguntas en tu chatbot para probar las nuevas funcionalidades.
Reemplaza los números de cédula y nombres con los de tu base de datos real.

---

## 1️⃣ CONSULTAS SIMPLES (Solo un dato)

### Nombre
```
¿Cuál es el nombre del paciente 12345678?
¿Cómo se llama el paciente con cédula 12345678?
Nombre del paciente 12345678
```

### Edad
```
¿Cuántos años tiene el paciente 12345678?
¿Qué edad tiene Juan Pérez?
Edad del paciente 12345678
```

### Teléfono
```
¿Cuál es el teléfono del paciente 12345678?
Número de contacto de Juan Pérez
Dame el teléfono de 12345678
```

### Email
```
¿Cuál es el correo del paciente 12345678?
Email de Juan Pérez
Dame el email del paciente 12345678
```

### Condiciones Médicas
```
¿El paciente 12345678 tiene diabetes?
¿Es fumador Juan Pérez?
¿Tiene alergias el paciente 12345678?
```

---

## 2️⃣ CONSULTAS PARCIALES (Información básica)

```
Dame información del paciente 12345678
Datos del paciente Juan Pérez
Info del paciente 12345678
Detalles del paciente Juan Pérez
```

**Respuesta esperada:** Nombre, cédula, edad y género

---

## 3️⃣ CONSULTAS COMPLETAS (Toda la información)

```
Dame toda la información completa del paciente 12345678
Todo sobre el paciente Juan Pérez
Información completa de 12345678
Datos completos del paciente Juan Pérez
```

**Respuesta esperada:** Todos los campos personales + historial médico + diagnósticos

---

## 4️⃣ CONSULTAS DE DIAGNÓSTICO

```
¿Cuál es el diagnóstico del paciente 12345678?
Diagnóstico de Juan Pérez
¿Qué diagnóstico tiene el paciente 12345678?
Dame el diagnóstico del paciente Juan Pérez
```

**Respuesta esperada:** Lista de diagnósticos con fechas

---

## 5️⃣ CONSULTAS DE RADIOGRAFÍAS (Con visualización)

### Con paciente específico
```
Muestra las radiografías del paciente 12345678
Ver las radiografías de Juan Pérez
Dame las imágenes del paciente 12345678
Envía las fotos del paciente Juan Pérez
Quiero ver las radiografías de 12345678
```

### Sin especificar paciente
```
Muestra las radiografías más recientes
Ver las últimas radiografías
Dame las radiografías recientes
```

**Respuesta esperada:** Texto + Imágenes de radiografías

---

## 6️⃣ CONSULTAS ESTADÍSTICAS

### Totales
```
¿Cuántos pacientes tengo?
Total de pacientes
¿Cuántos diagnósticos hay?
Total de radiografías
```

### Lista de pacientes
```
Dame la lista de todos los pacientes
Listado de pacientes
Todos los pacientes
```

**Respuesta esperada:** Estadísticas + lista opcional

---

## 7️⃣ CONSULTAS GENERALES

```
Hola
¿Qué puedes hacer?
Ayuda
¿Cómo funciona esto?
```

**Respuesta esperada:** Resumen del sistema + opciones de consulta

---

## 8️⃣ PRUEBAS DE PRECISIÓN (Verificar que NO da info extra)

### ❌ ANTES (Daba todo):
```
Pregunta: "¿Cuál es el nombre del paciente 12345678?"
Respuesta: Nombre + edad + teléfono + email + diabetes + fumador + alergias + diagnósticos + radiografías
```

### ✅ AHORA (Solo lo solicitado):
```
Pregunta: "¿Cuál es el nombre del paciente 12345678?"
Respuesta: "Juan Pérez"
```

---

## 9️⃣ PRUEBAS DE RADIOGRAFÍAS (Verificar control)

### ❌ ANTES (Mostraba siempre):
```
Pregunta: "Dame información del paciente 12345678"
Respuesta: Información + RADIOGRAFÍAS (no solicitadas)
```

### ✅ AHORA (Solo cuando se solicitan):
```
Pregunta: "Dame información del paciente 12345678"
Respuesta: Solo información (SIN radiografías)

Pregunta: "Muestra las radiografías del paciente 12345678"
Respuesta: Información + RADIOGRAFÍAS
```

---

## 🔟 CONSULTAS COMBINADAS

### Información + Diagnóstico
```
Dame la información y el diagnóstico del paciente 12345678
```

### Información completa + Radiografías
```
Dame toda la información completa del paciente 12345678 y muestra sus radiografías
```

---

## 🎯 CASOS DE USO REALES

### Caso 1: Consulta rápida antes de una cita
```
¿Cuántos años tiene el paciente 12345678?
¿Es fumador?
¿Tiene diabetes?
```

### Caso 2: Revisión completa de historial
```
Dame toda la información completa del paciente 12345678
```

### Caso 3: Análisis de diagnóstico
```
¿Cuál es el diagnóstico del paciente 12345678?
Muestra las radiografías del paciente 12345678
```

### Caso 4: Estadísticas del consultorio
```
¿Cuántos pacientes tengo?
Dame la lista de todos los pacientes
```

---

## 🧪 PRUEBAS DE VARIACIONES (Lenguaje natural)

El chatbot debe entender diferentes formas de preguntar lo mismo:

### Para nombre:
```
¿Cuál es el nombre del paciente 12345678?
¿Cómo se llama el paciente 12345678?
Nombre de 12345678
¿Quién es el paciente 12345678?
```

### Para edad:
```
¿Cuántos años tiene el paciente 12345678?
¿Qué edad tiene 12345678?
Edad del paciente 12345678
```

### Para radiografías:
```
Muestra las radiografías de 12345678
Ver las radiografías de 12345678
Dame las radiografías de 12345678
Envía las radiografías de 12345678
Quiero ver las radiografías de 12345678
```

---

## ✅ CHECKLIST DE PRUEBAS

Marca cada prueba después de realizarla:

- [ ] Consulta simple (solo nombre)
- [ ] Consulta simple (solo edad)
- [ ] Consulta simple (solo teléfono)
- [ ] Consulta parcial (info básica)
- [ ] Consulta completa (toda la info)
- [ ] Consulta de diagnóstico
- [ ] Consulta de radiografías (con paciente)
- [ ] Consulta de radiografías (sin paciente)
- [ ] Consulta estadística
- [ ] Consulta general
- [ ] Verificar que NO da info extra
- [ ] Verificar que NO muestra radiografías sin solicitar
- [ ] Probar variaciones de lenguaje natural

---

## 🐛 REPORTAR PROBLEMAS

Si encuentras algún problema, anota:

1. **Pregunta exacta que hiciste:**
   ```
   [Tu pregunta aquí]
   ```

2. **Respuesta que obtuviste:**
   ```
   [Respuesta del chatbot]
   ```

3. **Respuesta que esperabas:**
   ```
   [Lo que debería haber respondido]
   ```

---

## 💡 TIPS PARA MEJORES RESULTADOS

1. **Sé específico:** Usa cédulas o nombres completos
2. **Usa verbos de acción:** "muestra", "dame", "ver" para radiografías
3. **Especifica el alcance:** "completa", "toda", "solo" según lo que necesites
4. **Lenguaje natural:** Pregunta como hablarías con un colega

---

## 🎓 EJEMPLOS AVANZADOS

### Búsqueda por nombre (sin cédula)
```
¿Cuál es la edad de María García?
Dame información de Juan Pérez
Diagnóstico de Ana López
```

### Consultas múltiples
```
¿Cuántos pacientes tengo con diabetes?
Lista de pacientes fumadores
```

### Consultas clínicas
```
¿Qué tratamiento recomiendas para el paciente 12345678?
Análisis del diagnóstico de Juan Pérez
```

---

## 📊 RESULTADOS ESPERADOS

| Tipo de Consulta | Tiempo de Respuesta | Precisión |
|------------------|---------------------|-----------|
| Simple | < 1 segundo | 100% |
| Parcial | 1-2 segundos | 95% |
| Completa | 2-3 segundos | 95% |
| Con radiografías | 2-4 segundos | 95% |
| Estadísticas | 1-2 segundos | 100% |

---

¡Prueba todas estas consultas y disfruta de tu chatbot mejorado! 🚀
