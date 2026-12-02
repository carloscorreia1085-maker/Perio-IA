    <form action="guardar_paciente.php" id="patientForm" method="post">
   <div class="form-section">
        <h2><i class="fas fa-user-plus"></i> Nuevo Paciente</h2>

        <!-- Mensajes de éxito/error -->
        <div id="formMessages"></div>

        <!-- Sección de información básica -->
        <h4><i class="fas fa-id-card"></i> Información Básica</h4>
        <div class="form-grid">
            <!-- Fila 1 -->
            <div class="form-group">
                <label for="nombre_paciente">Nombre</label>
                <input type="text" id="nombre_paciente" name="nombre_paciente" required>
            </div>
            <div class="form-group">
                <label for="apellido_paciente">Apellido</label>
                <input type="text" id="apellido_paciente" name="apellido_paciente" required>
            </div>

            <!-- Fila 2 -->
            <div class="form-group">
                <label for="cedula_paciente">Cédula</label>
                <input type="text" id="cedula_paciente" name="cedula_paciente" required>
            </div>
            <div class="form-group">
                <label for="edad">Edad</label>
                <input type="number" id="edad" name="edad" required>
            </div>

            <!-- Fila 3 -->
            <div class="form-group">
                <label for="genero">Género</label>
                <select id="genero" name="genero" required>
                    <option value="M">Masculino</option>
                    <option value="F">Femenino</option>
                </select>
            </div>
            <div class="form-group">
                <label for="telefono_paciente">Teléfono</label>
                <input type="text" id="telefono_paciente" name="telefono_paciente" required>
            </div>

            <!-- Fila 4 -->
            <div class="form-group">
                <label for="correo_paciente">Correo</label>
                <input type="email" id="correo_paciente" name="correo_paciente">
            </div>
            <div class="form-group"></div> <!-- Espacio vacío para mantener alineación -->
        </div>

        <!-- Sección de historial médico -->
        <h4><i class="fas fa-heartbeat"></i> Historial Médico</h4>
        <div class="form-grid">
            <!-- Fila 1 -->
            <div class="form-group">
                <label for="diabetes">Diabetes</label>
                <select id="diabetes_paciente" name="diabetes_paciente">
                    <option value="No">No</option>
                    <option value="Sí">Sí</option>
                </select>
            </div>
            <div class="form-group">
                <label for="fumador">Fumador</label>
                <select id="fumador_paciente" name="fumador_paciente">
                    <option value="No fuma">No fuma</option>
                    <option value="Menos de 10">Menos de 10/día</option>
                    <option value="Más de 10">Más de 10/día</option>
                </select>
            </div>

            <!-- Fila 2 -->
            <div class="form-group">
                <label for="alergias">Alergias (opcional)</label>
                <input type="text" id="alergias_paciente" name="alergias_paciente" placeholder="Ej: Penicilina, polen...">
            </div>
            <div class="form-group"></div> <!-- Espacio vacío -->
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Registrar Paciente
        </button>
    </div>
    </form>