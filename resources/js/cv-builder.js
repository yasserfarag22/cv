
class CVBuilder {
    constructor() {
        this.previewFrame = document.getElementById('live-preview-frame');
        this.autoSaveTimer = null;
        this.init();
    }

    init() {
        this.setupFormListeners();
        this.setupAutoSave();
        this.setupDragAndDrop();
        this.setupImagePreview();
    }

    // Real-time form updates
    setupFormListeners() {
        const forms = document.querySelectorAll('form[data-live-preview]');

        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, textarea, select');

            inputs.forEach(input => {
                input.addEventListener('input', () => {
                    this.debounce(() => this.updatePreview(), 500);
                });
            });
        });
    }

    // Auto-save functionality
    setupAutoSave() {
        const forms = document.querySelectorAll('form[data-auto-save]');

        forms.forEach(form => {
            const inputs = form.querySelectorAll('input, textarea, select');

            inputs.forEach(input => {
                input.addEventListener('input', () => {
                    this.debounce(() => this.autoSave(form), 2000);
                });
            });
        });
    }

    autoSave(form) {
        const formData = new FormData(form);

        // Show saving indicator
        this.showNotification('جاري الحفظ...', 'info');

        fetch(form.action, {
            method: 'POST',
            body: formData,
            headers: {
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    this.showNotification('✓ تم الحفظ تلقائياً', 'success');
                }
            })
            .catch(error => {
                this.showNotification('فشل الحفظ التلقائي', 'error');
                console.error('Auto-save error:', error);
            });
    }

    // Live preview update
    updatePreview() {
        if (!this.previewFrame) return;

        const cvId = this.previewFrame.dataset.cvId;

        fetch(`/cv/${cvId}/preview-data`)
            .then(response => response.json())
            .then(data => {
                // Update preview iframe content
                this.previewFrame.src = this.previewFrame.src; // Reload iframe
            })
            .catch(error => {
                console.error('Preview update error:', error);
            });
    }

    // Drag and drop for reordering
    setupDragAndDrop() {
        const draggableContainers = document.querySelectorAll('[data-sortable]');

        draggableContainers.forEach(container => {
            const items = container.querySelectorAll('[data-sortable-item]');

            items.forEach(item => {
                item.draggable = true;

                item.addEventListener('dragstart', (e) => {
                    item.classList.add('dragging');
                    e.dataTransfer.effectAllowed = 'move';
                });

                item.addEventListener('dragend', (e) => {
                    item.classList.remove('dragging');
                    this.updateOrder(container);
                });
            });

            container.addEventListener('dragover', (e) => {
                e.preventDefault();
                const afterElement = this.getDragAfterElement(container, e.clientY);
                const dragging = container.querySelector('.dragging');

                if (afterElement == null) {
                    container.appendChild(dragging);
                } else {
                    container.insertBefore(dragging, afterElement);
                }
            });
        });
    }

    getDragAfterElement(container, y) {
        const draggableElements = [...container.querySelectorAll('[data-sortable-item]:not(.dragging)')];

        return draggableElements.reduce((closest, child) => {
            const box = child.getBoundingClientRect();
            const offset = y - box.top - box.height / 2;

            if (offset < 0 && offset > closest.offset) {
                return { offset: offset, element: child };
            } else {
                return closest;
            }
        }, { offset: Number.NEGATIVE_INFINITY }).element;
    }

    updateOrder(container) {
        const items = container.querySelectorAll('[data-sortable-item]');
        const orders = [];

        items.forEach((item, index) => {
            orders.push({
                id: item.dataset.itemId,
                order: index
            });
        });

        // Send update to server
        fetch('/cv/update-order', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
            },
            body: JSON.stringify({ orders: orders })
        });
    }

    // Image preview before upload
    setupImagePreview() {
        const imageInputs = document.querySelectorAll('input[type="file"][accept*="image"]');

        imageInputs.forEach(input => {
            input.addEventListener('change', (e) => {
                const file = e.target.files[0];
                if (file) {
                    const reader = new FileReader();

                    reader.onload = (e) => {
                        const preview = input.nextElementSibling;
                        if (preview && preview.classList.contains('image-preview')) {
                            preview.innerHTML = `<img src="${e.target.result}" style="max-width: 150px; border-radius: 8px;">`;
                        } else {
                            const previewDiv = document.createElement('div');
                            previewDiv.className = 'image-preview';
                            previewDiv.innerHTML = `<img src="${e.target.result}" style="max-width: 150px; border-radius: 8px; margin-top: 10px;">`;
                            input.parentNode.insertBefore(previewDiv, input.nextSibling);
                        }
                    };

                    reader.readAsDataURL(file);
                }
            });
        });
    }

    // Utility functions
    debounce(func, wait) {
        clearTimeout(this.autoSaveTimer);
        this.autoSaveTimer = setTimeout(func, wait);
    }

    showNotification(message, type = 'info') {
        // Remove existing notifications
        const existing = document.querySelector('.notification-toast');
        if (existing) existing.remove();

        const notification = document.createElement('div');
        notification.className = `notification-toast notification-${type}`;
        notification.textContent = message;
        notification.style.cssText = `
            position: fixed;
            bottom: 20px;
            left: 20px;
            background: ${type === 'success' ? '#48bb78' : type === 'error' ? '#f56565' : '#667eea'};
            color: white;
            padding: 15px 25px;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
            z-index: 10000;
            animation: slideIn 0.3s ease-out;
        `;

        document.body.appendChild(notification);

        setTimeout(() => {
            notification.style.animation = 'slideOut 0.3s ease-out';
            setTimeout(() => notification.remove(), 300);
        }, 3000);
    }
}

// Form validation
class FormValidator {
    constructor() {
        this.forms = document.querySelectorAll('form[data-validate]');
        this.init();
    }

    init() {
        this.forms.forEach(form => {
            form.addEventListener('submit', (e) => {
                if (!this.validateForm(form)) {
                    e.preventDefault();
                }
            });
        });
    }

    validateForm(form) {
        let isValid = true;
        const inputs = form.querySelectorAll('[required]');

        inputs.forEach(input => {
            if (!input.value.trim()) {
                this.showError(input, 'هذا الحقل مطلوب');
                isValid = false;
            } else {
                this.clearError(input);
            }
        });

        // Email validation
        const emailInputs = form.querySelectorAll('input[type="email"]');
        emailInputs.forEach(input => {
            if (input.value && !this.isValidEmail(input.value)) {
                this.showError(input, 'البريد الإلكتروني غير صحيح');
                isValid = false;
            }
        });

        return isValid;
    }

    isValidEmail(email) {
        return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email);
    }

    showError(input, message) {
        input.classList.add('error');
        const errorDiv = input.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('error-message')) {
            errorDiv.textContent = message;
        } else {
            const error = document.createElement('div');
            error.className = 'error-message';
            error.textContent = message;
            error.style.color = '#f56565';
            error.style.fontSize = '12px';
            error.style.marginTop = '5px';
            input.parentNode.insertBefore(error, input.nextSibling);
        }
    }

    clearError(input) {
        input.classList.remove('error');
        const errorDiv = input.nextElementSibling;
        if (errorDiv && errorDiv.classList.contains('error-message')) {
            errorDiv.remove();
        }
    }
}

// ATS Score Checker
class ATSScoreChecker {
    constructor(cvId) {
        this.cvId = cvId;
        this.scoreElement = document.getElementById('ats-score');
    }

    async checkScore() {
        try {
            const response = await fetch(`/cv/${this.cvId}/ats-score`);
            const data = await response.json();

            this.displayScore(data.score, data.suggestions);
        } catch (error) {
            console.error('ATS Score check error:', error);
        }
    }

    displayScore(score, suggestions) {
        if (!this.scoreElement) return;

        const color = score >= 80 ? '#48bb78' : score >= 60 ? '#ed8936' : '#f56565';

        this.scoreElement.innerHTML = `
            <div style="text-align: center; padding: 20px; background: white; border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
                <div style="font-size: 48px; font-weight: bold; color: ${color}; margin-bottom: 10px;">
                    ${score}%
                </div>
                <p style="color: #718096; margin-bottom: 20px;">نسبة التوافق مع أنظمة ATS</p>

                ${suggestions && suggestions.length > 0 ? `
                    <div style="text-align: right; margin-top: 20px;">
                        <h4 style="margin-bottom: 10px;">اقتراحات للتحسين:</h4>
                        <ul style="list-style: none; padding: 0;">
                            ${suggestions.map(s => `<li style="padding: 8px; background: #f7fafc; margin-bottom: 5px; border-radius: 6px;">• ${s}</li>`).join('')}
                        </ul>
                    </div>
                ` : ''}
            </div>
        `;
    }
}

// Keywords Analyzer
class KeywordsAnalyzer {
    constructor() {
        this.jobDescriptionInput = document.getElementById('job-description');
        this.analyzeBtn = document.getElementById('analyze-keywords');
        this.resultsDiv = document.getElementById('keywords-results');

        if (this.analyzeBtn) {
            this.analyzeBtn.addEventListener('click', () => this.analyze());
        }
    }

    async analyze() {
        const jobDescription = this.jobDescriptionInput.value;
        if (!jobDescription) {
            alert('الرجاء إدخال وصف الوظيفة');
            return;
        }

        // Extract keywords using simple NLP
        const keywords = this.extractKeywords(jobDescription);
        this.displayResults(keywords);
    }

    extractKeywords(text) {
        // Simple keyword extraction (في التطبيق الحقيقي، استخدم AI/NLP library)
        const commonWords = ['the', 'a', 'an', 'and', 'or', 'but', 'in', 'on', 'at', 'to', 'for'];
        const words = text.toLowerCase().split(/\W+/);
        const wordCount = {};

        words.forEach(word => {
            if (word.length > 3 && !commonWords.includes(word)) {
                wordCount[word] = (wordCount[word] || 0) + 1;
            }
        });

        return Object.entries(wordCount)
            .sort((a, b) => b[1] - a[1])
            .slice(0, 10)
            .map(([word, count]) => ({ word, count }));
    }

    displayResults(keywords) {
        this.resultsDiv.innerHTML = `
            <h4>الكلمات المفتاحية المهمة:</h4>
            <div style="display: flex; flex-wrap: wrap; gap: 10px; margin-top: 15px;">
                ${keywords.map(k => `
                    <span style="background: #667eea; color: white; padding: 8px 15px; border-radius: 20px;">
                        ${k.word} (${k.count})
                    </span>
                `).join('')}
            </div>
            <p style="margin-top: 15px; color: #718096;">
                تأكد من تضمين هذه الكلمات في سيرتك الذاتية لزيادة فرص القبول
            </p>
        `;
    }
}

// Initialize everything
document.addEventListener('DOMContentLoaded', () => {
    new CVBuilder();
    new FormValidator();

    // Initialize ATS checker if on CV edit page
    const cvId = document.querySelector('[data-resumes-id]')?.dataset.cvId;
    if (cvId) {
        const atsChecker = new ATSScoreChecker(cvId);
        const checkButton = document.getElementById('check-ats-score');
        if (checkButton) {
            checkButton.addEventListener('click', () => atsChecker.checkScore());
        }
    }

    // Initialize keywords analyzer if element exists
    if (document.getElementById('analyze-keywords')) {
        new KeywordsAnalyzer();
    }
});

// Add CSS animations
const style = document.createElement('style');
style.textContent = `
    @keyframes slideIn {
        from {
            transform: translateX(-100%);
            opacity: 0;
        }
        to {
            transform: translateX(0);
            opacity: 1;
        }
    }

    @keyframes slideOut {
        from {
            transform: translateX(0);
            opacity: 1;
        }
        to {
            transform: translateX(-100%);
            opacity: 0;
        }
    }

    .dragging {
        opacity: 0.5;
    }

    input.error, textarea.error, select.error {
        border-color: #f56565 !important;
    }
`;
document.head.appendChild(style);
