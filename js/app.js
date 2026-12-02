document.addEventListener('DOMContentLoaded', function() {
    // Variables globales
    let currentPanel = 'dashboard';
    let selectedPatient = null;
    
    // Elementos del DOM
    const elements = {
        sidebar: document.querySelector('.app-sidebar'),
        sidebarToggle: document.querySelector('.sidebar-toggle'),
        contentArea: document.getElementById('contentArea'),
        contentPanels: document.querySelectorAll('.content-panel'),
        menuButtons: document.querySelectorAll('.menu-btn'),
        actionCards: document.querySelectorAll('.action-card'),
        quickActionButtons: document.querySelectorAll('.quick-actions .action-btn'),
        patientItems: document.querySelectorAll('.patient-item'),
        step1NextBtn: document.getElementById('step1NextBtn'),
        startDiagnosisBtn: document.getElementById('startDiagnosisBtn'),
        savePatientBtn: document.getElementById('savePatientBtn'),
        saveDiagnosisBtn: document.getElementById('saveDiagnosisBtn'),
        printResultsBtn: document.getElementById('printResultsBtn'),
        searchPatientBtn: document.getElementById('searchPatientBtn'),
        printBtn: document.getElementById('printBtn'),
        patientSearch: document.getElementById('patientSearch'),
        connectionStatus: document.getElementById('connectionStatus'),
        statusDot: document.querySelector('#connectionStatus .status-dot'),
        statusText: document.querySelector('#connectionStatus .status-text'),
        modelActivity: document.getElementById('modelActivity'),
        retrainModelBtn: document.getElementById('retrainModelBtn'),
        viewMetricsBtn: document.getElementById('viewMetricsBtn'),
        docsBtn: document.getElementById('docsBtn'),
        quickDiagnosisBtn: document.getElementById('quickDiagnosisBtn'),
        compareHistoryBtn: document.getElementById('compareHistoryBtn'),
        steps: document.querySelectorAll('.step'),
        nextButtons: document.querySelectorAll('.btn-next'),
        prevButtons: document.querySelectorAll('.btn-prev'),
        analyzeImageBtn: document.getElementById('analyzeImageBtn'),
        selectImagesBtn: document.getElementById('selectImagesBtn'),
        uploadArea: document.getElementById('uploadArea'),
        imageUpload: document.getElementById('imageUpload'),
        imagePreviewContainer: document.getElementById('imagePreviewContainer'),
        step2NextBtn: document.getElementById('step2NextBtn'),
        printAnalysisBtn: document.getElementById('printAnalysisBtn'),
        diagnosisText: document.getElementById('diagnosisText'),
        confidenceText: document.getElementById('confidenceText'),
        modelHistoryList: document.getElementById('modelHistoryList'),
        pageTitle: document.getElementById('pageTitle')

        
    };

    // Funciones de utilidad
    const utils = {
        showPanel: function(panelId) {
            const panelTitle = document.querySelector(`#${panelId} .panel-header h3`);
            elements.pageTitle.textContent = panelTitle ? panelTitle.textContent.trim() : 'Panel Principal';
            
            elements.contentPanels.forEach(panel => panel.classList.remove('active'));
            document.getElementById(panelId).classList.add('active');
            currentPanel = panelId;
            
            elements.menuButtons.forEach(btn => {
                btn.classList.toggle('active', btn.dataset.panel === panelId);
            });
            
            if (window.innerWidth < 992) {
                elements.sidebar.classList.remove('active');
            }
        },
        
        showStep: function(stepId) {
            elements.steps.forEach(step => {
                step.classList.toggle('active', step.id === stepId);
            });
        },
        
        connectToModel: function() {
            elements.statusDot.classList.remove('connected');
            elements.statusText.textContent = 'Conectando...';
            elements.modelActivity.classList.add('active');
            
            setTimeout(() => {
                elements.statusDot.classList.add('connected');
                elements.statusText.textContent = 'Conectado';
                elements.modelActivity.classList.remove('active');
                this.showNotification('Conexión establecida con el modelo de IA', 'success');
            }, 2000);
        },
        
        showNotification: function(message, type = 'info') {
            const iconMap = {
                success: 'check-circle',
                error: 'exclamation-circle',
                info: 'info-circle'
            };
            
            const notification = document.createElement('div');
            notification.className = `notification ${type}`;
            notification.innerHTML = `
                <i class="fas fa-${iconMap[type] || 'info-circle'}"></i>
                <span>${message}</span>
                <button class="close-notification"><i class="fas fa-times"></i></button>
            `;
            
            Object.assign(notification.style, {
                position: 'fixed',
                top: '20px',
                right: '20px',
                zIndex: '1000',
                padding: 'var(--space-md) var(--space-lg)',
                borderRadius: 'var(--radius-md)',
                backgroundColor: `var(--${type === 'success' ? 'healthy' : type === 'error' ? 'danger' : 'info'}-color)`,
                color: 'white',
                display: 'flex',
                alignItems: 'center',
                gap: 'var(--space-sm)',
                boxShadow: 'var(--shadow-lg)',
                animation: 'fadeIn 0.3s ease forwards'
            });
            
            const closeBtn = notification.querySelector('.close-notification');
            closeBtn.addEventListener('click', () => {
                notification.style.animation = 'fadeOut 0.3s ease forwards';
                setTimeout(() => notification.remove(), 300);
            });
            
            document.body.appendChild(notification);
            setTimeout(() => {
                if (notification.parentNode) {
                    notification.style.animation = 'fadeOut 0.3s ease forwards';
                    setTimeout(() => notification.remove(), 300);
                }
            }, 5000);
        },
        
        handleImageUpload: function(files) {
            elements.imagePreviewContainer.innerHTML = '';
            
            Array.from(files).forEach((file, i) => {
                if (!file.type.match('image.*')) return;
                
                const reader = new FileReader();
                reader.onload = (e) => {
                    const imagePreview = document.createElement('div');
                    imagePreview.className = 'image-preview';
                    imagePreview.innerHTML = `
                        <img src="${e.target.result}" alt="Preview">
                        <div class="remove-image" data-index="${i}">
                            <i class="fas fa-times"></i>
                        </div>
                    `;
                    elements.imagePreviewContainer.appendChild(imagePreview);
                    
                    if (elements.imagePreviewContainer.children.length > 0) {
                        elements.step2NextBtn.disabled = false;
                        elements.analyzeImageBtn.disabled = false;
                    }
                };
                reader.readAsDataURL(file);
            });
        },
        
        simulateAnalysisResults: function() {
            const diagnoses = [
                { label: 'Saludable', value: Math.floor(Math.random() * 20), class: 'healthy' },
                { label: 'Gingivitis', value: Math.floor(Math.random() * 40), class: 'mild' },
                { label: 'Periodontitis Leve', value: Math.floor(Math.random() * 70), class: 'moderate' },
                { label: 'Periodontitis Avanzada', value: Math.floor(Math.random() * 50), class: 'severe' }
            ];
            
            diagnoses.sort((a, b) => b.value - a.value);
            
            elements.diagnosisText.textContent = `${diagnoses[0].label} (${diagnoses[0].value}%)`;
            
            const probabilityChart = document.querySelector('.probability-chart');
            probabilityChart.innerHTML = '';
            
            diagnoses.forEach(diagnosis => {
                const item = document.createElement('div');
                item.className = 'probability-item';
                item.innerHTML = `
                    <span class="probability-label">${diagnosis.label}</span>
                    <div class="probability-bar-container">
                        <div class="probability-bar ${diagnosis.class}" style="width: ${diagnosis.value}%"></div>
                        <span class="probability-value">${diagnosis.value}%</span>
                    </div>
                `;
                probabilityChart.appendChild(item);
            });
        }
    };

    // Funciones de manejo de datos
    const dataHandler = {
        cargarPacientes: async function(searchTerm = '') {
            try {
                const patientList = document.getElementById('patientList');
                
                // Mostrar estado de carga
                patientList.innerHTML = `
                    <div class="loading-state">
                        <i class="fas fa-spinner fa-spin"></i>
                        <span>Cargando pacientes...</span>
                    </div>
                `;
                
                // Realizar la petición con parámetro de búsqueda
                const response = await fetch(`/get_pacientes?search=${encodeURIComponent(searchTerm)}`);
                if (!response.ok) throw new Error('Error en la respuesta del servidor');
                
                const data = await response.json();
                if (!data.success) throw new Error(data.message || 'Error en los datos');
                
                patientList.innerHTML = '';
                
                if (data.pacientes.length === 0) {
                    patientList.innerHTML = `
                        <div class="empty-state">
                            <i class="fas fa-user-slash"></i>
                            <p>No se encontraron pacientes</p>
                            ${searchTerm ? `<small>Para el término: "${searchTerm}"</small>` : ''}
                        </div>
                    `;
                    return;
                }
                
                // Crear elementos para cada paciente
                data.pacientes.forEach(paciente => {
                    const item = document.createElement('div');
                    item.className = 'patient-item';
                    item.dataset.patientId = paciente.id;
                    
                    // Formatear el ID según tu ejemplo (PER-AÑO-ID)
                    const formattedId = `PER-${new Date().getFullYear()}-${String(paciente.id).padStart(3, '0')}`;
                    
                    item.innerHTML = `
                        <div class="patient-avatar">
                            <i class="fas fa-user"></i>
                        </div>
                        <div class="patient-info">
                            <h5>${paciente.nombre_completo}</h5>
                            <p>ID: ${formattedId} | ${paciente.edad} años</p>
                            <div class="patient-meta">
                                <small>Cédula: ${paciente.cedula}</small>
                                ${paciente.telefono ? `<small>Tel: ${paciente.telefono}</small>` : ''}
                            </div>
                        </div>
                    `;
                    
                    // Manejar selección de paciente
                    item.addEventListener('click', function() {
                        document.querySelectorAll('.patient-item').forEach(i => {
                            i.classList.remove('selected');
                        });
                        this.classList.add('selected');
                        selectedPatient = this.dataset.patientId;
                        elements.step1NextBtn.disabled = false;
                        
                        // Almacenar datos completos del paciente seleccionado
                        sessionStorage.setItem('selectedPatientData', JSON.stringify(
                            data.pacientes.find(p => p.id == paciente.id)
                        ));
                    });
                    
                    patientList.appendChild(item);
                });
                
                // Sincronización de estado con el backend
                const syncStatus = document.createElement('div');
                syncStatus.className = 'sync-status';
                syncStatus.innerHTML = `
                    <small>
                        <i class="fas fa-database"></i>
                        Sincronizado: ${new Date().toLocaleTimeString()}
                        <span class="sync-indicator"></span>
                    </small>
                `;
                patientList.appendChild(syncStatus);
                
            } catch (error) {
                console.error('Error al cargar pacientes:', error);
                
                const patientList = document.getElementById('patientList');
                patientList.innerHTML = `
                    <div class="error-state">
                        <i class="fas fa-exclamation-triangle"></i>
                        <p>Error al cargar pacientes</p>
                        <small>${error.message}</small>
                        <button class="btn-retry" onclick="app.cargarPacientes()">
                            <i class="fas fa-sync-alt"></i> Reintentar
                        </button>
                    </div>
                `;
                
                utils.showNotification('Error al cargar pacientes: ' + error.message, 'error');
            }
        },
        
        guardarPaciente: async function() {
            const requiredFields = [
                'patientName', 'patient_lastname', 'patient_id_card',
                'patientAge', 'patientGender', 'patientPhone'
            ];
            
            let isValid = true;
            requiredFields.forEach(fieldId => {
                const field = document.getElementById(fieldId);
                if (!field.value) {
                    field.style.borderColor = 'var(--danger-color)';
                    isValid = false;
                } else {
                    field.style.borderColor = '';
                }
            });
            
            if (!isValid) {
                utils.showNotification('Complete todos los campos requeridos', 'error');
                return;
            }
            
            const pacienteData = {
                nombre: document.getElementById('patientName').value,
                apellido: document.getElementById('patient_lastname').value,
                cedula: document.getElementById('patient_id_card').value,
                edad: document.getElementById('patientAge').value,
                genero: document.getElementById('patientGender').value,
                telefono: document.getElementById('patientPhone').value,
                email: document.getElementById('patientEmail').value || '',
                historial_medico: document.getElementById('medicalHistory').value || '',
                historial_dental: document.getElementById('dentalHistory').value || ''
            };
            
            try {
                elements.savePatientBtn.disabled = true;
                elements.savePatientBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
                
                const response = await fetch('/api/pacientes', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(pacienteData)
                });
                
                if (response.ok) {
                    utils.showNotification('Paciente guardado exitosamente', 'success');
                    await this.cargarPacientes();
                    setTimeout(() => utils.showPanel('dashboard'), 1000);
                } else {
                    const error = await response.json();
                    throw new Error(error.error || 'Error al guardar paciente');
                }
            } catch (error) {
                console.error('Error:', error);
                utils.showNotification(error.message, 'error');
            } finally {
                elements.savePatientBtn.disabled = false;
                elements.savePatientBtn.innerHTML = '<i class="fas fa-save"></i> Guardar';
            }
        },
        
        guardarDiagnostico: async function() {
            if (!selectedPatient) {
                utils.showNotification('Seleccione un paciente', 'error');
                return;
            }
            
            const diagnosticoText = elements.diagnosisText.textContent;
            const confidence = parseFloat(elements.confidenceText.textContent.match(/\d+/)[0]) / 100;
            
            // Obtener imagen si existe
            let imagen_url = '';
            const imagePreview = document.querySelector('.image-preview img');
            if (imagePreview) {
                try {
                    const response = await fetch(imagePreview.src);
                    const blob = await response.blob();
                    const file = new File([blob], 'diagnostico.jpg', { type: 'image/jpeg' });
                    
                    const formData = new FormData();
                    formData.append('file', file);
                    
                    const uploadResponse = await fetch('/api/upload', {
                        method: 'POST',
                        body: formData
                    });
                    
                    if (uploadResponse.ok) {
                        const uploadData = await uploadResponse.json();
                        imagen_url = uploadData.url;
                    }
                } catch (error) {
                    console.error('Error al subir imagen:', error);
                }
            }
            
            const diagnosticoData = {
                paciente_id: selectedPatient,
                diagnostico: diagnosticoText.split(' (')[0],
                confianza: confidence,
                parametros: {
                    severidad: diagnosticoText.match(/\((.*?)%\)/)[1] + '%',
                    hallazgos: Array.from(document.querySelectorAll('.image-findings li')).map(li => li.textContent)
                },
                recomendaciones: [
                    "Limpieza profesional profunda",
                    "Raspado y alisado radicular",
                    "Control cada 3 meses"
                ],
                imagen_url: imagen_url
            };
            
            try {
                elements.saveAnalysisBtn.disabled = true;
                elements.saveAnalysisBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Guardando...';
                
                const response = await fetch('/api/diagnosticos', {
                    method: 'POST',
                    headers: { 'Content-Type': 'application/json' },
                    body: JSON.stringify(diagnosticoData)
                });
                
                if (response.ok) {
                    utils.showNotification('Diagnóstico guardado exitosamente', 'success');
                    
                    const newItem = document.createElement('div');
                    newItem.className = 'history-item';
                    newItem.innerHTML = `
                        <div class="history-date">Ahora</div>
                        <div class="history-diagnosis moderate">${diagnosticoText}</div>
                        <div class="history-confidence">${Math.round(confidence * 100)}%</div>
                    `;
                    elements.modelHistoryList.insertBefore(newItem, elements.modelHistoryList.firstChild);
                    
                    if (elements.modelHistoryList.children.length > 5) {
                        elements.modelHistoryList.removeChild(elements.modelHistoryList.lastChild);
                    }
                    
                    setTimeout(() => utils.showPanel('dashboard'), 1000);
                } else {
                    const error = await response.json();
                    throw new Error(error.error || 'Error al guardar diagnóstico');
                }
            } catch (error) {
                console.error('Error:', error);
                utils.showNotification(error.message, 'error');
            } finally {
                elements.saveAnalysisBtn.disabled = false;
                elements.saveAnalysisBtn.innerHTML = '<i class="fas fa-file-medical"></i> Guardar Análisis';
            }
        },
        
        analizarImagenes: async function() {
            if (!selectedPatient || elements.imagePreviewContainer.children.length === 0) {
                utils.showNotification('Seleccione un paciente y al menos una imagen', 'error');
                return;
            }
            
            elements.modelActivity.classList.add('active');
            utils.showNotification('Analizando imágenes...', 'info');
            
            try {
                setTimeout(async () => {
                    elements.modelActivity.classList.remove('active');
                    utils.showStep('step3');
                    utils.showNotification('Análisis completado', 'success');
                    utils.simulateAnalysisResults();
                }, 3000);
            } catch (error) {
                elements.modelActivity.classList.remove('active');
                console.error('Error:', error);
                utils.showNotification(error.message, 'error');
            }
        }
    };

    // Event Listeners
    elements.sidebarToggle.addEventListener('click', () => {
        elements.sidebar.classList.toggle('active');
    });
    
    elements.menuButtons.forEach(btn => {
        btn.addEventListener('click', () => utils.showPanel(btn.dataset.panel));
    });
    
    elements.actionCards.forEach(card => {
        card.addEventListener('click', () => utils.showPanel(card.dataset.panel));
    });
    
    elements.quickActionButtons.forEach(btn => {
        if (btn.dataset.panel) {
            btn.addEventListener('click', () => utils.showPanel(btn.dataset.panel));
        }
    });
    
    elements.step1NextBtn.addEventListener('click', () => utils.showStep('step2'));
    
    elements.nextButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            if (btn.dataset.next) utils.showStep(btn.dataset.next);
        });
    });
    
    elements.prevButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            if (btn.dataset.prev) utils.showStep(btn.dataset.prev);
        });
    });
    
    elements.startDiagnosisBtn.addEventListener('click', () => utils.showStep('step2'));
    
    elements.savePatientBtn.addEventListener('click', () => dataHandler.guardarPaciente());
    elements.saveDiagnosisBtn.addEventListener('click', () => dataHandler.guardarDiagnostico());
    
    elements.printResultsBtn.addEventListener('click', () => {
        utils.showNotification('Preparando documento para impresión...', 'info');
    });
    
    elements.searchPatientBtn.addEventListener('click', () => {
        utils.showPanel('diagnosis');
        utils.showStep('step1');
        elements.patientSearch.focus();
    });
    
    elements.printBtn.addEventListener('click', () => {
        utils.showNotification('Preparando para imprimir...', 'info');
    });
    
    elements.patientSearch.addEventListener('input', () => {
        const term = elements.patientSearch.value.toLowerCase();
        const patientItems = document.querySelectorAll('.patient-item');
        
        patientItems.forEach(item => {
            const nombre = item.querySelector('h5').textContent.toLowerCase();
            const info = item.querySelector('p').textContent.toLowerCase();
            item.style.display = (nombre.includes(term) || info.includes(term)) ? 'flex' : 'none';
        });
    });;
    
    elements.retrainModelBtn.addEventListener('click', () => {
        utils.showNotification('Reentrenando modelo...', 'info');
        elements.modelActivity.classList.add('active');
        setTimeout(() => {
            elements.modelActivity.classList.remove('active');
            utils.showNotification('Modelo reentrenado', 'success');
        }, 3000);
    });
    
    elements.viewMetricsBtn.addEventListener('click', () => utils.showPanel('statistics'));
    elements.docsBtn.addEventListener('click', () => utils.showNotification('Abriendo documentación...', 'info'));
    elements.quickDiagnosisBtn.addEventListener('click', () => utils.showPanel('diagnosis'));
    elements.compareHistoryBtn.addEventListener('click', () => utils.showPanel('history'));
    
    elements.selectImagesBtn.addEventListener('click', () => elements.imageUpload.click());
    
    elements.uploadArea.addEventListener('dragover', (e) => {
        e.preventDefault();
        elements.uploadArea.classList.add('dragover');
    });
    
    elements.uploadArea.addEventListener('dragleave', () => {
        elements.uploadArea.classList.remove('dragover');
    });
    
    elements.uploadArea.addEventListener('drop', (e) => {
        e.preventDefault();
        elements.uploadArea.classList.remove('dragover');
        utils.handleImageUpload(e.dataTransfer.files);
    });
    
    elements.imageUpload.addEventListener('change', () => {
        if (elements.imageUpload.files.length > 0) {
            utils.handleImageUpload(elements.imageUpload.files);
        }
    });
    
    elements.imagePreviewContainer.addEventListener('click', (e) => {
        if (e.target.closest('.remove-image')) {
            e.target.closest('.image-preview').remove();
            
            if (elements.imagePreviewContainer.children.length === 0) {
                elements.step2NextBtn.disabled = true;
                elements.analyzeImageBtn.disabled = true;
            }
        }
    });
    
    elements.analyzeImageBtn.addEventListener('click', () => dataHandler.analizarImagenes());
    elements.printAnalysisBtn.addEventListener('click', () => {
        utils.showNotification('Preparando reporte para impresión...', 'info');
    });

    // Inicialización
    const init = () => {
        // Añadir estilos dinámicos para las notificaciones
        const style = document.createElement('style');
        style.textContent = `
            @keyframes fadeOut {
                from { opacity: 1; transform: translateY(0); }
                to { opacity: 0; transform: translateY(-20px); }
            }
            
            .notification {
                position: fixed;
                top: 20px;
                right: 20px;
                z-index: 1000;
                padding: var(--space-md) var(--space-lg);
                border-radius: var(--radius-md);
                background-color: var(--info-color);
                color: white;
                display: flex;
                align-items: center;
                gap: var(--space-sm);
                box-shadow: var(--shadow-lg);
                animation: fadeIn 0.3s ease forwards;
            }
            
            .notification.success {
                background-color: var(--healthy-color);
            }
            
            .notification.error {
                background-color: var(--danger-color);
            }
            
            .close-notification {
                background: none;
                border: none;
                color: white;
                cursor: pointer;
                padding: 0;
            }
        `;
        document.head.appendChild(style);
        
        utils.showPanel('dashboard');
        utils.connectToModel();
        dataHandler.cargarPacientes();
        
        // Simular actividad del modelo
        setInterval(() => {
            if (Math.random() > 0.7) {
                elements.modelActivity.classList.add('active');
                
                setTimeout(() => {
                    elements.modelActivity.classList.remove('active');
                    
                    const diagnoses = ['Sin periodontitis', 'Periodontitis leve', 'Periodontitis moderada', 'Periodontitis grave'];
                    const severities = ['healthy', 'mild', 'moderate', 'severe'];
                    const randomIndex = Math.floor(Math.random() * diagnoses.length);
                    
                    const newItem = document.createElement('div');
                    newItem.className = 'history-item';
                    newItem.innerHTML = `
                        <div class="history-date">Ahora</div>
                        <div class="history-diagnosis ${severities[randomIndex]}">${diagnoses[randomIndex]}</div>
                        <div class="history-confidence">${Math.floor(85 + Math.random() * 15)}%</div>
                    `;
                    
                    elements.modelHistoryList.insertBefore(newItem, elements.modelHistoryList.firstChild);
                    
                    if (elements.modelHistoryList.children.length > 5) {
                        elements.modelHistoryList.removeChild(elements.modelHistoryList.lastChild);
                    }
                }, 1500);
            }
        }, 30000);
    };

    // Iniciar la aplicación
    init();
});
document.getElementById('savePatientBtn').addEventListener('click', function(e) {
    e.preventDefault();
    
    const formData = new FormData(document.getElementById('patientForm'));
    
    fetch('/guardar_paciente', {
        method: 'POST',
        body: formData
    })
    .then(response => {
        if (!response.ok) {
            throw new Error('Error en la respuesta del servidor');
        }
        return response.json();
    })
    .then(data => {
        if (data.success) {
            // Redirigir si el paciente se guardó correctamente
            window.location.href = '../index.php';
        } else {
            throw new Error(data.message || 'Error desconocido');
        }
    })
    .catch(error => {
        console.error('Error:', error);
        utils.showNotification('Ocurrió un error: ' + error.message, 'error');
    });
});
//previsualizar imagenes 
// Función para previsualizar imágenes seleccionadas
// Event listeners para la previsualización de imágenes
document.addEventListener('DOMContentLoaded', function() {
    const imageUpload = document.getElementById('imageUpload');
    const uploadArea = document.getElementById('uploadArea');
    const previewGrid = document.getElementById('previewGrid');
    const previewHeader = document.querySelector('.preview-header');
    const clearSelectionBtn = document.getElementById('clearSelectionBtn');
    const step2NextBtn = document.getElementById('step2NextBtn');
    
    // Manejar selección de archivos
    imageUpload.addEventListener('change', function(e) {
        handleFiles(e.target.files);
    });
    
    // Manejar arrastrar y soltar
    uploadArea.addEventListener('dragover', function(e) {
        e.preventDefault();
        uploadArea.classList.add('dragover');
    });
    
    uploadArea.addEventListener('dragleave', function() {
        uploadArea.classList.remove('dragover');
    });
    
    uploadArea.addEventListener('drop', function(e) {
        e.preventDefault();
        uploadArea.classList.remove('dragover');
        if (e.dataTransfer.files.length) {
            imageUpload.files = e.dataTransfer.files;
            handleFiles(e.dataTransfer.files);
        }
    });
    
    // Limpiar selección
    clearSelectionBtn.addEventListener('click', function() {
        imageUpload.value = '';
        previewGrid.innerHTML = '';
        previewHeader.style.display = 'none';
        step2NextBtn.disabled = true;
    });
    
    // Función para manejar los archivos seleccionados
    function handleFiles(files) {
        if (!files || files.length === 0) return;
        
        previewGrid.innerHTML = '';
        previewHeader.style.display = 'flex';
        step2NextBtn.disabled = false;
        
        // Mostrar cada imagen seleccionada
        Array.from(files).forEach(file => {
            if (!file.type.match('image.*')) {
                utils.showNotification(`El archivo ${file.name} no es una imagen válida`, 'error');
                return;
            }
            
            const reader = new FileReader();
            
            reader.onload = function(e) {
                const previewItem = document.createElement('div');
                previewItem.className = 'preview-item';
                previewItem.innerHTML = `
                    <div class="preview-image-container">
                        <img src="${e.target.result}" alt="${file.name}">
                        <span class="file-name">${file.name}</span>
                        <span class="file-size">${formatFileSize(file.size)}</span>
                    </div>
                    <button type="button" class="btn-remove-image" data-file="${file.name}">
                        <i class="fas fa-times"></i>
                    </button>
                `;
                previewGrid.appendChild(previewItem);
                
                // Agregar evento para eliminar imagen individual
                previewItem.querySelector('.btn-remove-image').addEventListener('click', function() {
                    previewItem.remove();
                    updateFileList(file.name);
                    
                    if (previewGrid.children.length === 0) {
                        previewHeader.style.display = 'none';
                        step2NextBtn.disabled = true;
                    }
                });
            };
            
            reader.readAsDataURL(file);
        });
    }
    
    // Actualizar la lista de archivos después de eliminar uno
    function updateFileList(fileNameToRemove) {
        const dataTransfer = new DataTransfer();
        const files = imageUpload.files;
        
        Array.from(files).forEach(file => {
            if (file.name !== fileNameToRemove) {
                dataTransfer.items.add(file);
            }
        });
        
        imageUpload.files = dataTransfer.files;
    }
    
    // Formatear tamaño de archivo
function formatFileSize(bytes) {
    if (bytes === 0) return '0 Bytes';
    const k = 1024;
    const sizes = ['Bytes', 'KB', 'MB', 'GB'];
    const i = Math.floor(Math.log(bytes) / Math.log(k));
    return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
}
});

// Event listener para el input de archivos
// Previsualizar imágenes seleccionadas
// Manejar el evento click del botón para seleccionar imágenes
document.getElementById('selectImagesBtn').addEventListener('click', function() {
    const fileInput = document.getElementById('imageUpload');
    if (fileInput) {
        fileInput.click(); // Simular el clic en el input de tipo file
    } else {
        console.error('No se encontró el input de tipo file con ID "imageUpload".');
    }
});

// Actualizar lista de archivos después de eliminar uno
function updateFileList(fileNameToRemove) {
    const dataTransfer = new DataTransfer();
    const files = document.getElementById('imageUpload').files;

    Array.from(files).forEach(file => {
        if (file.name !== fileNameToRemove) {
            dataTransfer.items.add(file);
        }
    });

    document.getElementById('imageUpload').files = dataTransfer.files;
}
document.getElementById('imageUpload').addEventListener('change', function(event) {
    const files = event.target.files;
    const previewGrid = document.getElementById('previewGrid');
    const previewHeader = document.querySelector('.preview-header');
    const submitButton = document.getElementById('step2NextBtn');

    // Limpiar vista previa anterior
    previewGrid.innerHTML = '';
    previewHeader.style.display = files.length > 0 ? 'block' : 'none';

    if (files.length === 0) {
        submitButton.disabled = true; // Deshabilitar el botón si no hay imágenes
        return;
    }

    Array.from(files).forEach(file => {
        if (!file.type.match('image.*')) {
            alert(`El archivo ${file.name} no es una imagen válida.`);
            return;
        }

        const reader = new FileReader();
        reader.onload = function(e) {
            const previewItem = document.createElement('div');
            previewItem.className = 'preview-item';
            previewItem.innerHTML = `
                <img src="${e.target.result}" alt="${file.name}" class="preview-image">
                <span class="file-name">${file.name}</span>
            `;
            previewGrid.appendChild(previewItem);
        };
        reader.readAsDataURL(file);
    });

    // Habilitar el botón "Siguiente" si hay imágenes seleccionadas
    submitButton.disabled = false;
});
// Actualizar lista de archivos después de eliminar uno
function updateFileList(fileNameToRemove) {
    const dataTransfer = new DataTransfer();
    const files = document.getElementById('imageUpload').files;

    Array.from(files).forEach(file => {
        if (file.name !== fileNameToRemove) {
            dataTransfer.items.add(file);
        }
    });

    document.getElementById('imageUpload').files = dataTransfer.files;
}
document.getElementById('imageUpload').addEventListener('change', function() {
    const submitButton = document.getElementById('step2NextBtn');
    submitButton.disabled = this.files.length === 0;
});
// guardar radiografia del paciente 
const dataHandler = {
    // ... (código existente)
    
    subirRadiografia: async function(file, idPaciente, descripcion = "Radiografía periodontal") {
        try {
            const formData = new FormData();
            formData.append('file', file);
            formData.append('id_paciente', idPaciente);
            formData.append('descripcion', descripcion);
            formData.append('diagnostico', ''); // Inicialmente vacío
            formData.append('severidad', ''); // Inicialmente vacío

            const response = await fetch('/upload_radiografia', {
                method: 'POST',
                body: formData
            });

            if (!response.ok) throw new Error('Error en la respuesta del servidor');
            
            const data = await response.json();
            if (!data.success) throw new Error(data.message || 'Error al subir radiografía');
            
            return data;
        } catch (error) {
            console.error('Error al subir radiografía:', error);
            utils.showNotification(`Error al subir radiografía: ${error.message}`, 'error');
            throw error;
        }
    },
    
    // ... (resto del código existente)
};



// Subida de la imagen radiografica
document.getElementById('uploadForm').addEventListener('submit', async function(e) {
    e.preventDefault();

    const fileInput = document.getElementById('imageUpload');
    const files = fileInput.files;
    const patientId = document.getElementById('hiddenPatientId').value;

    if (!files || files.length === 0) {
        alert('Seleccione al menos una imagen.');
        return;
    }

    if (!patientId) {
        alert('Seleccione un paciente primero.');
        return;
    }

    try {
        const submitBtn = document.getElementById('step2NextBtn');
        submitBtn.disabled = true;
        submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Subiendo...';

        for (let i = 0; i < files.length; i++) {
            const formData = new FormData();
            formData.append('file', files[i]);
            formData.append('id_paciente', patientId);
            formData.append('descripcion', `Radiografía ${i + 1} del ${new Date().toLocaleDateString()}`);

            const response = await fetch('/guardar_radiografia', {
                method: 'POST',
                body: formData
            });

            const data = await response.json();
            if (!data.success) {
                throw new Error(data.message || 'Error al subir la radiografía.');
            }
        }

        alert('Radiografías subidas exitosamente.');
        document.getElementById('uploadForm').reset();
        document.getElementById('previewGrid').innerHTML = '';
        document.querySelector('.preview-header').style.display = 'none';
    } catch (error) {
        console.error('Error al subir radiografías:', error);
        alert('Ocurrió un error al subir las radiografías.');
    } finally {
        const submitBtn = document.getElementById('step2NextBtn');
        submitBtn.disabled = false;
        submitBtn.innerHTML = 'Siguiente';
    }
});



//carcar radiografia 
// Función para cargar radiografías de un paciente
dataHandler.cargarRadiografias = async function(idPaciente) {
    try {
        const response = await fetch(`/get_radiografias/${idPaciente}`);
        const data = await response.json();
        
        if (!data.success) throw new Error(data.message || 'Error al obtener radiografías');
        
        return data.radiografias;
    } catch (error) {
        console.error('Error al cargar radiografías:', error);
        utils.showNotification('Error al cargar radiografías del paciente', 'error');
        return [];
    }
};

// Mostrar radiografías en el historial
function mostrarRadiografias(radiografias) {
    const container = document.getElementById('radiografiasContainer');
    if (!container) return;
    
    container.innerHTML = '';
    
    if (radiografias.length === 0) {
        container.innerHTML = '<p class="no-results">No hay radiografías para este paciente.</p>';
        return;
    }
    
    radiografias.forEach(rad => {
        const radElement = document.createElement('div');
        radElement.className = 'radiografia-item';
        radElement.innerHTML = `
            <div class="radiografia-img">
                <img src="${rad.ruta_archivo}" alt="Radiografía ${rad.id}" loading="lazy">
            </div>
            <div class="radiografia-info">
                <p><strong>Fecha:</strong> ${new Date(rad.fecha_subida).toLocaleDateString()}</p>
                <p><strong>Descripción:</strong> ${rad.descripcion || 'N/A'}</p>
                ${rad.diagnostico ? `<p><strong>Diagnóstico:</strong> ${rad.diagnostico}</p>` : ''}
                ${rad.severidad ? `<p><strong>Severidad:</strong> ${rad.severidad}</p>` : ''}
                <button class="btn-view-rad" data-id="${rad.id}">
                    <i class="fas fa-search-plus"></i> Ampliar
                </button>
            </div>
        `;
        container.appendChild(radElement);
    });
}

document.addEventListener('DOMContentLoaded', function () {
    const step1NextBtn = document.getElementById('step1NextBtn');
    const hiddenPatientId = document.getElementById('id_Paciente');

    // Al hacer clic en "Siguiente" en el paso 1
    step1NextBtn.addEventListener('click', function () {
        const selectedPatient = sessionStorage.getItem('selectedPatient');
        if (selectedPatient) {
            const patientData = JSON.parse(selectedPatient);
            hiddenPatientId.value = patientData.id; // Asigna el ID del paciente al campo oculto
        } else {
            alert('Por favor, selecciona un paciente antes de continuar.');
        }
    });
});

document.querySelectorAll('.patient-item').forEach(item => {
    item.addEventListener('click', function () {
        // Remover la clase 'selected' de todos los pacientes
        document.querySelectorAll('.patient-item').forEach(i => i.classList.remove('selected'));
        
        // Agregar la clase 'selected' al paciente actual
        this.classList.add('selected');
        
        // Obtener el ID y otros datos del paciente
        const patientId = this.dataset.patientId;
        const patientName = this.querySelector('h5').textContent;
        
        // Guardar los datos del paciente seleccionado en sessionStorage
        sessionStorage.setItem('selectedPatient', JSON.stringify({
            id: patientId,
            name: patientName
        }));
        
        // Habilitar el botón "Siguiente"
        document.getElementById('step1NextBtn').disabled = false;
    });
});
// pasar al paso3
document.addEventListener('DOMContentLoaded', function () {
    const uploadForm = document.getElementById('uploadForm');
    const step2NextBtn = document.getElementById('step2NextBtn');
    const step2 = document.getElementById('step2');
    const step3 = document.getElementById('step3');

    // Verificar que los elementos existen
    if (!uploadForm || !step2NextBtn || !step2 || !step3) {
        console.error('No se encontraron todos los elementos necesarios');
        return;
    }

    uploadForm.addEventListener('submit', function (event) {
        event.preventDefault();

        const formData = new FormData(uploadForm);

        // Mostrar carga
        step2NextBtn.disabled = true;
        step2NextBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Procesando...';

        fetch('/guardar_radiografia', {
            method: 'POST',
            body: formData
        })
        .then(response => {
            if (!response.ok) {
                throw new Error('Network response was not ok');
            }
            return response.json();
        })
        .then(data => {
            if (data.success) {
                console.log('Éxito al guardar:', data.message);
                // Cambiar al paso 3
                step2.style.display = 'none';
                step3.style.display = 'block';
                
                // Alternativamente, si usas clases:
                // step2.classList.remove('active');
                // step3.classList.add('active');
                
                // Scroll al paso 3 para asegurar visibilidad
                step3.scrollIntoView({ behavior: 'smooth' });
            } else {
                throw new Error(data.message || 'Error desconocido del servidor');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            alert('Error al guardar la radiografía: ' + error.message);
        })
        .finally(() => {
            step2NextBtn.disabled = false;
            step2NextBtn.innerHTML = 'Siguiente <i class="fas fa-arrow-right"></i>';
        });
    });
});

// mensaje de error si no se sube 
document.getElementById('uploadForm').addEventListener('submit', async function (event) {
    event.preventDefault(); // Evita el envío del formulario por defecto

    const fileInput = document.getElementById('imageUpload');
    const files = fileInput.files;

    if (!files || files.length === 0) {
        alert('Por favor, selecciona al menos un archivo antes de subir.');
        return; // Detén la ejecución si no hay archivos
    }

    const formData = new FormData(this);

    try {
        const response = await fetch('/guardar_radiografia', {
            method: 'POST',
            body: formData
        });

        if (response.ok) {
            const result = await response.json();
            if (result.success) {
                // Subida exitosa
                localStorage.setItem('uploadSuccess', 'true');
                window.location.href = '/index'; // Redirige al índice
            } else {
                alert(result.message || 'Error al subir la radiografía.');
            }
        } else {
            alert('Error al subir la radiografía.');
        }
    } catch (error) {
        console.error('Error:', error);
        alert('Error al subir la radiografía.');
    }
});
document.addEventListener('DOMContentLoaded', function () {
    const alert = document.getElementById('upload-success-message');

    if (localStorage.getItem('uploadSuccess') === 'true') {
        // Verifica si hay mensajes de error en la página
        const errorMessages = document.querySelectorAll('.alert.alert-error');
        if (errorMessages.length === 0) {
            alert.style.display = 'block';

            // Ocultar automáticamente después de 5 segundos
            setTimeout(() => {
                alert.classList.add('hide');
            }, 5000);
        }

        // Limpia el indicador para que no se muestre nuevamente
        localStorage.removeItem('uploadSuccess');
    }
});


// Funcion para mostrar el numero de pacientes en mid programa 
document.addEventListener('DOMContentLoaded', function () {
    async function updateTotalPacientesCount() {
        const totalPacientesElement = document.getElementById('totalPacientesCount');
        if (!totalPacientesElement) return;

        try {
            // Realizar la solicitud al archivo PHP
            const response = await fetch('get_total_pacientes.php');
            const data = await response.json();

            if (data.success) {
                // Actualizar el contenido del elemento con el total de pacientes
                totalPacientesElement.textContent = data.total_pacientes;
            } else {
                totalPacientesElement.textContent = 'Error';
                console.error('Error al obtener el total de pacientes:', data.message);
            }
        } catch (error) {
            totalPacientesElement.textContent = 'Error';
            console.error('Error de comunicación al obtener el total de pacientes:', error);
        }
    }

    // Llamar a la función para actualizar el contador al cargar la página
    updateTotalPacientesCount();
});



//Funcion para el formulario del diagnostico 
document.addEventListener('DOMContentLoaded', function() {
    // Manejar la navegación entre pasos
    const steps = document.querySelectorAll('.diagnosis-step');
    
    // Botón Siguiente paso 1
    document.getElementById('diagnosisStep1Next').addEventListener('click', function() {
        const selectedPatient = JSON.parse(sessionStorage.getItem('selectedPatient'));
        if (selectedPatient) {
            document.getElementById('diagnosisPatientId').value = selectedPatient.id;
            loadPatientRadiographies(selectedPatient.id);
            goToStep('diagnosisStep2');
        }
    });
    
    // Botón Siguiente paso 2
    document.getElementById('diagnosisStep2Next').addEventListener('click', function() {
        goToStep('diagnosisStep3');
        // Establecer fecha actual como predeterminada
        document.getElementById('fecha_diagnostico').value = new Date().toISOString().split('T')[0];
    });
    
    // Botones Anterior
    document.querySelectorAll('.btn-prev').forEach(btn => {
        btn.addEventListener('click', function() {
            const prevStep = this.getAttribute('data-prev');
            goToStep(prevStep);
        });
    });
    
    // Función para cambiar entre pasos
    function goToStep(stepId) {
        steps.forEach(step => step.classList.remove('active'));
        document.getElementById(stepId).classList.add('active');
    }
    
    // Cargar pacientes para el paso 1
    function loadPatients(search = '') {
        const patientList = document.getElementById('diagnosisPatientList');
        patientList.innerHTML = '<div class="loading-state"><i class="fas fa-spinner fa-spin"></i> Cargando pacientes...</div>';
        
        fetch(`get_pacientes.php?search=${encodeURIComponent(search)}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.pacientes.length > 0) {
                    patientList.innerHTML = '';
                    data.pacientes.forEach(paciente => {
                        const item = document.createElement('div');
                        item.className = 'patient-item';
                        item.innerHTML = `
                            <div class="patient-avatar"><i class="fas fa-user"></i></div>
                            <div class="patient-info">
                                <h5>${paciente.nombre} ${paciente.apellido}</h5>
                                <p>Cédula: ${paciente.cedula} | Edad: ${paciente.edad}</p>
                            </div>
                        `;
                        
                        item.addEventListener('click', function() {
                            document.querySelectorAll('.patient-item').forEach(i => i.classList.remove('selected'));
                            this.classList.add('selected');
                            sessionStorage.setItem('selectedPatient', JSON.stringify(paciente));
                            document.getElementById('diagnosisStep1Next').disabled = false;
                        });
                        
                        patientList.appendChild(item);
                    });
                } else {
                    patientList.innerHTML = '<div class="empty-state"><i class="fas fa-user-slash"></i> No se encontraron pacientes</div>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                patientList.innerHTML = '<div class="error-state"><i class="fas fa-exclamation-triangle"></i> Error al cargar pacientes</div>';
            });
    }
    
    // Cargar radiografías del paciente para el paso 2
    function loadPatientRadiographies(patientId) {
        const select = document.getElementById('radiographySelect');
        select.innerHTML = '<option value="">Cargando radiografías...</option>';
        
        fetch(`get_radiografias.php?id_paciente=${patientId}`)
            .then(response => response.json())
            .then(data => {
                if (data.success && data.radiografias.length > 0) {
                    select.innerHTML = '<option value="">No asociar radiografía</option>';
                    data.radiografias.forEach(radio => {
                        const option = document.createElement('option');
                        option.value = radio.id_radiografia;
                        option.textContent = `Radiografía ${radio.id_radiografia} (${radio.fecha_subida})`;
                        select.appendChild(option);
                    });
                } else {
                    select.innerHTML = '<option value="">No hay radiografías para este paciente</option>';
                }
            })
            .catch(error => {
                console.error('Error:', error);
                select.innerHTML = '<option value="">Error al cargar radiografías</option>';
            });
    }
    
    // Búsqueda en tiempo real de pacientes
    document.getElementById('diagnosisPatientSearch').addEventListener('input', function() {
        loadPatients(this.value);
    });
    
    // Envío del formulario final
    document.getElementById('periodontalDiagnosisForm').addEventListener('submit', function(e) {
        e.preventDefault();
        
        const formData = new FormData(this);
        
        fetch(this.action, {
            method: 'POST',
            body: formData
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                showFlashMessage('Diagnóstico guardado correctamente', 'success');
                // Resetear el formulario
                this.reset();
                // Volver al paso 1
                goToStep('diagnosisStep1');
                document.getElementById('diagnosisStep1Next').disabled = true;
            } else {
                showFlashMessage(data.message || 'Error al guardar el diagnóstico', 'error');
            }
        })
        .catch(error => {
            console.error('Error:', error);
            showFlashMessage('Error de conexión con el servidor', 'error');
        });
    });
    
    // Cargar pacientes al inicio
    loadPatients();
});
