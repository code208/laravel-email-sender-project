<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Sender</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .container {
            background: rgba(255, 255, 255, 0.95);
            padding: 40px;
            border-radius: 20px;
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
            backdrop-filter: blur(10px);
            width: 100%;
            max-width: 500px;
            position: relative;
            overflow: hidden;
        }

        .container::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 5px;
            background: linear-gradient(90deg, #667eea, #764ba2);
        }

        h1 {
               color: #8b7cff;
            text-align: center;
            margin-bottom: 30px;
            font-size: 2.2em;
            font-weight: 600;
            position: relative;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        label {
            display: block;
            margin-bottom: 8px;
            color: #555;
            font-weight: 500;
            font-size: 0.95em;
        }

        input[type="text"],
        input[type="email"],
        textarea {
            width: 100%;
            padding: 15px;
            border: 2px solid #e1e5e9;
            border-radius: 10px;
            font-size: 16px;
            transition: all 0.3s ease;
            background: #fff;
            font-family: inherit;
        }

        input[type="text"]:focus,
        input[type="email"]:focus,
        textarea:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            transform: translateY(-2px);
        }

        textarea {
            resize: vertical;
            min-height: 120px;
            max-height: 200px;
        }

        .btn-container {
            text-align: center;
            margin-top: 30px;
        }

        .send-btn {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            padding: 15px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
            min-width: 160px;
        }

        .send-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 20px rgba(102, 126, 234, 0.3);
        }

        .send-btn:active {
            transform: translateY(0);
        }

        .send-btn:disabled {
            opacity: 0.7;
            cursor: not-allowed;
            transform: none;
        }

        .spinner {
            display: none;
            width: 20px;
            height: 20px;
            border: 2px solid #ffffff;
            border-top: 2px solid transparent;
            border-radius: 50%;
            animation: spin 1s linear infinite;
            margin-right: 10px;
        }

        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }

        .alert {
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-weight: 500;
            display: none;
        }

        .alert.success {
            background: rgba(76, 175, 80, 0.1);
            color: #4caf50;
            border: 1px solid rgba(76, 175, 80, 0.2);
        }

        .alert.error {
            background: rgba(244, 67, 54, 0.1);
            color: #f44336;
            border: 1px solid rgba(244, 67, 54, 0.2);
        }

        .char-count {
            font-size: 0.85em;
            color: #888;
            text-align: right;
            margin-top: 5px;
        }

        .required {
            color: #f44336;
        }

        .email-preview {
            background: #f8f9fa;
            border: 1px solid #e1e5e9;
            border-radius: 10px;
            padding: 20px;
            margin-top: 20px;
            display: none;
        }

        .email-preview h3 {
            color: #333;
            margin-bottom: 15px;
            font-size: 1.1em;
        }

        .preview-field {
            margin-bottom: 10px;
        }

        .preview-label {
            font-weight: 600;
            color: #555;
            display: inline-block;
            width: 80px;
        }

        .preview-value {
            color: #333;
        }

        .preview-toggle {
            background: transparent;
            border: 1px solid #667eea;
            color: #667eea;
            padding: 8px 16px;
            border-radius: 5px;
            cursor: pointer;
            font-size: 14px;
            margin-left: 10px;
            transition: all 0.3s ease;
        }

        .preview-toggle:hover {
            background: #667eea;
            color: white;
        }

        @media (max-width: 480px) {
            .container {
                padding: 20px;
                margin: 10px;
            }
            
            h1 {
                font-size: 1.8em;
            }
            
            .send-btn {
                width: 100%;
                padding: 15px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>📧 Send Email</h1>
        
        <div id="alert" class="alert"></div>
        
        <form id="emailForm" action="send-email" method="post">
            <!-- CSRF Token for Laravel -->
            <input type="hidden" name="_token" value="{{ csrf_token() }}">
            
            <div class="form-group">
                <label for="to">To <span class="required">*</span></label>
                <input type="text" id="to" name="to" placeholder="Enter Email Address" required>
            </div>
            
            <div class="form-group">
                <label for="subject">Subject <span class="required">*</span></label>
                <input type="text" id="subject" name="subject" placeholder="Enter Email Subject" required>
            </div>
            
            <div class="form-group">
                <label for="message">Message <span class="required">*</span></label>
                <textarea id="message" name="message" placeholder="Enter Email Message" required></textarea>
                <div class="char-count">
                    <span id="charCount">0</span> characters
                </div>
            </div>
            
            <div class="btn-container">
                <button type="submit" class="send-btn" id="sendBtn">
                    <span class="spinner" id="spinner"></span>
                    <span id="btnText">Send Email</span>
                </button>
                <button type="button" class="preview-toggle" id="previewBtn">Preview</button>
            </div>
        </form>
        
        <div id="emailPreview" class="email-preview">
            <h3>Email Preview</h3>
            <div class="preview-field">
                <span class="preview-label">To:</span>
                <span class="preview-value" id="previewTo"></span>
            </div>
            <div class="preview-field">
                <span class="preview-label">Subject:</span>
                <span class="preview-value" id="previewSubject"></span>
            </div>
            <div class="preview-field">
                <span class="preview-label">Message:</span>
                <div class="preview-value" id="previewMessage"></div>
            </div>
        </div>
    </div>

    <script>
        class EmailSender {
            constructor() {
                this.form = document.getElementById('emailForm');
                this.alertDiv = document.getElementById('alert');
                this.sendBtn = document.getElementById('sendBtn');
                this.spinner = document.getElementById('spinner');
                this.btnText = document.getElementById('btnText');
                this.previewBtn = document.getElementById('previewBtn');
                this.previewDiv = document.getElementById('emailPreview');
                this.charCount = document.getElementById('charCount');
                this.messageTextarea = document.getElementById('message');
                
                this.initializeEventListeners();
                this.loadDraftFromStorage();
            }

            initializeEventListeners() {
                this.form.addEventListener('submit', (e) => this.handleSubmit(e));
                this.previewBtn.addEventListener('click', () => this.togglePreview());
                this.messageTextarea.addEventListener('input', () => this.updateCharCount());
                
                // Auto-save draft functionality
                ['to', 'subject', 'message'].forEach(field => {
                    document.getElementById(field).addEventListener('input', () => this.saveDraft());
                });
                
                // Input validation
                document.getElementById('to').addEventListener('blur', (e) => this.validateEmail(e.target));
                document.getElementById('subject').addEventListener('blur', (e) => this.validateRequired(e.target));
                document.getElementById('message').addEventListener('blur', (e) => this.validateRequired(e.target));
            }

            validateEmail(input) {
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (input.value && !emailPattern.test(input.value)) {
                    input.style.borderColor = '#f44336';
                    this.showAlert('Please enter a valid email address', 'error');
                } else {
                    input.style.borderColor = '#e1e5e9';
                }
            }

            validateRequired(input) {
                if (!input.value.trim()) {
                    input.style.borderColor = '#f44336';
                } else {
                    input.style.borderColor = '#e1e5e9';
                }
            }

            updateCharCount() {
                const count = this.messageTextarea.value.length;
                this.charCount.textContent = count;
                
                if (count > 1000) {
                    this.charCount.style.color = '#f44336';
                } else if (count > 800) {
                    this.charCount.style.color = '#ff9800';
                } else {
                    this.charCount.style.color = '#888';
                }
            }

            saveDraft() {
                const formData = new FormData(this.form);
                const draft = {
                    to: formData.get('to'),
                    subject: formData.get('subject'),
                    message: formData.get('message'),
                    timestamp: new Date().toISOString()
                };
                
                // Note: In a real application, this would save to localStorage
                // For this demo, we'll just store in memory
                this.currentDraft = draft;
            }

            loadDraftFromStorage() {
                // In a real application, this would load from localStorage
                // For demo purposes, we'll skip this functionality
            }

            togglePreview() {
                if (this.previewDiv.style.display === 'none' || !this.previewDiv.style.display) {
                    this.updatePreview();
                    this.previewDiv.style.display = 'block';
                    this.previewBtn.textContent = 'Hide Preview';
                } else {
                    this.previewDiv.style.display = 'none';
                    this.previewBtn.textContent = 'Preview';
                }
            }

            updatePreview() {
                const formData = new FormData(this.form);
                document.getElementById('previewTo').textContent = formData.get('to') || 'Not specified';
                document.getElementById('previewSubject').textContent = formData.get('subject') || 'No subject';
                document.getElementById('previewMessage').textContent = formData.get('message') || 'No message';
            }

            async handleSubmit(e) {
                // For Laravel backend, let the form submit normally
                // Just do client-side validation
                
                if (!this.validateForm()) {
                    e.preventDefault();
                    return;
                }
                
                this.setLoading(true);
                
                // Let the form submit to Laravel backend
                // The loading state will be cleared when the page reloads/redirects
            }

            validateForm() {
                const to = document.getElementById('to').value.trim();
                const subject = document.getElementById('subject').value.trim();
                const message = document.getElementById('message').value.trim();
                
                if (!to || !subject || !message) {
                    this.showAlert('Please fill in all required fields', 'error');
                    return false;
                }
                
                // Basic email validation (less strict for text input)
                const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
                if (!emailPattern.test(to)) {
                    this.showAlert('Please enter a valid email address', 'error');
                    return false;
                }
                
                return true;
            }

            // Remove the sendEmail method as we're using Laravel backend

            setLoading(isLoading) {
                this.sendBtn.disabled = isLoading;
                this.spinner.style.display = isLoading ? 'inline-block' : 'none';
                this.btnText.textContent = isLoading ? 'Sending...' : 'Send Email';
            }

            showAlert(message, type) {
                this.alertDiv.textContent = message;
                this.alertDiv.className = `alert ${type}`;
                this.alertDiv.style.display = 'block';
                
                setTimeout(() => {
                    this.alertDiv.style.display = 'none';
                }, 5000);
            }
        }

        // Initialize the email sender when the page loads
        document.addEventListener('DOMContentLoaded', () => {
            new EmailSender();
        });
    </script>
</body>
</html>