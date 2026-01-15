import './bootstrap';
import './components';
import Alpine from 'alpinejs';

// Set Alpine as global before starting
window.Alpine = Alpine;

// Global Alpine.js data components
document.addEventListener('alpine:init', () => {
    // Multi-step form handler
    Alpine.data('multiStepForm', () => ({
        currentStep: 1,
        totalSteps: 6,
        
        nextStep() {
            if (this.currentStep < this.totalSteps) {
                this.currentStep++;
            }
        },
        
        prevStep() {
            if (this.currentStep > 1) {
                this.currentStep--;
            }
        },
        
        goToStep(step) {
            if (step >= 1 && step <= this.totalSteps) {
                this.currentStep = step;
            }
        }
    }));
    
    // File upload preview
    Alpine.data('fileUpload', () => ({
        fileName: '',
        filePreview: null,
        
        handleFileSelect(event) {
            const file = event.target.files[0];
            if (file) {
                this.fileName = file.name;
                
                // Preview for images
                if (file.type.startsWith('image/')) {
                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.filePreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                }
            }
        },
        
        clearFile() {
            this.fileName = '';
            this.filePreview = null;
        }
    }));
});

// Start Alpine after all configurations
Alpine.start();
