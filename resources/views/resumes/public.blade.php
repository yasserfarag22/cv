@extends('layouts.dashboard')

@section('title', 'ATS Optimization Dashboard')

@section('content')
    <div class="page-header">
        <div>
            <h1 class="page-title">لوحة تحكم ATS</h1>
            <p class="page-subtitle">تحسين سيرتك الذاتية لتتوافق مع أنظمة تتبع المتقدمين</p>
        </div>
    </div>

    <!-- ATS Score Card -->
    <div class="card" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
        <div style="text-align: center; padding: 40px;">
            <h2 style="font-size: 24px; margin-bottom: 20px; opacity: 0.95;">نسبة التوافق مع ATS</h2>

            <div id="ats-score-display" style="font-size: 72px; font-weight: bold; margin-bottom: 20px;">
                --
            </div>

            <p style="font-size: 18px; opacity: 0.9;">من 100</p>

            <button id="check-ats-score" class="btn" style="background: white; color: #667eea; margin-top: 30px; font-size: 16px; padding: 15px 40px;" data-cv-id="{{ $cv->slug }}">
                <span>🔍</span>
                <span>فحص النسبة الآن</span>
            </button>
        </div>
    </div>

    <!-- Score Breakdown -->
    <div id="score-breakdown" style="display: none;">
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white;">
                    👤
                </div>
                <div class="stat-value" id="personal-score">0</div>
                <div class="stat-label">المعلومات الشخصية</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #48bb78 0%, #38a169 100%); color: white;">
                    💼
                </div>
                <div class="stat-value" id="experience-score">0</div>
                <div class="stat-label">الخبرات العملية</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #ed8936 0%, #dd6b20 100%); color: white;">
                    🎓
                </div>
                <div class="stat-value" id="education-score">0</div>
                <div class="stat-label">التعليم</div>
            </div>

            <div class="stat-card">
                <div class="stat-icon" style="background: linear-gradient(135deg, #4299e1 0%, #3182ce 100%); color: white;">
                    🛠️
                </div>
                <div class="stat-value" id="skills-score">0</div>
                <div class="stat-label">المهارات</div>
            </div>
        </div>
    </div>

    <!-- Suggestions -->
    <div id="suggestions-section" style="display: none;">
        <div class="card">
            <h2 class="card-header">💡 اقتراحات للتحسين</h2>
            <div id="suggestions-list"></div>
        </div>
    </div>

    <!-- Keywords Analyzer -->
    <div class="card">
        <h2 class="card-header">🔑 محلل الكلمات المفتاحية</h2>
        <p style="color: #718096; margin-bottom: 20px;">
            الصق وصف الوظيفة هنا لاستخراج الكلمات المفتاحية المهمة
        </p>

        <div class="form-group">
            <label class="form-label">وصف الوظيفة</label>
            <textarea id="job-description" class="form-control" rows="8"
                      placeholder="الصق وصف الوظيفة الكامل هنا..."></textarea>
        </div>

        <button id="analyze-keywords" class="btn btn-primary">
            <span>🔍</span>
            <span>تحليل الكلمات المفتاحية</span>
        </button>

        <div id="keywords-results" style="margin-top: 30px;"></div>
    </div>

    <!-- Optimization Tips -->
    <div class="card">
        <h2 class="card-header">📚 نصائح التحسين</h2>
        <div id="optimization-tips">
            <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 20px;">
                <!-- Tips will be loaded here -->
            </div>
        </div>
    </div>

    <style>
        .tip-card {
            background: #f7fafc;
            padding: 20px;
            border-radius: 12px;
            border-right: 4px solid #667eea;
        }

        .tip-icon {
            font-size: 32px;
            margin-bottom: 10px;
        }

        .tip-title {
            font-size: 16px;
            font-weight: bold;
            margin-bottom: 8px;
            color: #2d3748;
        }

        .tip-description {
            font-size: 14px;
            color: #4a5568;
            line-height: 1.6;
        }

        .keyword-badge {
            display: inline-block;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 10px 20px;
            border-radius: 20px;
            margin: 5px;
            font-weight: 600;
        }

        .suggestion-item {
            padding: 15px;
            background: #fef5e7;
            border-right: 3px solid #f39c12;
            border-radius: 8px;
            margin-bottom: 10px;
            display: flex;
            align-items: center;
            gap: 10px;
        }
    </style>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const checkBtn = document.getElementById('check-ats-score');
                const cvId = checkBtn.dataset.cvId;

                // Check ATS Score
                checkBtn.addEventListener('click', async function() {
                    checkBtn.disabled = true;
                    checkBtn.innerHTML = '<span>⏳</span><span>جاري الفحص...</span>';

                    try {
                        const response = await fetch(`/cv/${cvId}/ats-score`);
                        const data = await response.json();

                        displayScore(data);
                        loadOptimizationTips();
                    } catch (error) {
                        alert('حدث خطأ أثناء الفحص');
                        console.error(error);
                    } finally {
                        checkBtn.disabled = false;
                        checkBtn.innerHTML = '<span>🔍</span><span>فحص النسبة الآن</span>';
                    }
                });

                function displayScore(data) {
                    const scoreDisplay = document.getElementById('ats-score-display');
                    const scoreBreakdown = document.getElementById('score-breakdown');
                    const suggestionsSection = document.getElementById('suggestions-section');

                    // Animate score
                    animateValue(scoreDisplay, 0, data.percentage, 1500);

                    // Show breakdown
                    scoreBreakdown.style.display = 'block';

                    // Display suggestions
                    if (data.suggestions && data.suggestions.length > 0) {
                        suggestionsSection.style.display = 'block';
                        const suggestionsList = document.getElementById('suggestions-list');
                        suggestionsList.innerHTML = data.suggestions.map(suggestion => `
                <div class="suggestion-item">
                    <span style="font-size: 20px;">💡</span>
                    <span>${suggestion}</span>
                </div>
            `).join('');
                    }
                }

                function animateValue(element, start, end, duration) {
                    let startTimestamp = null;
                    const step = (timestamp) => {
                        if (!startTimestamp) startTimestamp = timestamp;
                        const progress = Math.min((timestamp - startTimestamp) / duration, 1);
                        const value = Math.floor(progress * (end - start) + start);
                        element.textContent = value + '%';

                        // Change color based on score
                        if (value >= 80) {
                            element.style.color = '#48bb78';
                        } else if (value >= 60) {
                            element.style.color = '#ed8936';
                        } else {
                            element.style.color = '#f56565';
                        }

                        if (progress < 1) {
                            window.requestAnimationFrame(step);
                        }
                    };
                    window.requestAnimationFrame(step);
                }

                // Keywords Analyzer
                document.getElementById('analyze-keywords').addEventListener('click', async function() {
                    const jobDescription = document.getElementById('job-description').value;

                    if (!jobDescription.trim()) {
                        alert('الرجاء إدخال وصف الوظيفة');
                        return;
                    }

                    this.disabled = true;
                    this.innerHTML = '<span>⏳</span><span>جاري التحليل...</span>';

                    try {
                        const response = await fetch('/cv/analyze-keywords', {
                            method: 'POST',
                            headers: {
                                'Content-Type': 'application/json',
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
                            },
                            body: JSON.stringify({ job_description: jobDescription })
                        });

                        const data = await response.json();

                        const resultsDiv = document.getElementById('keywords-results');
                        resultsDiv.innerHTML = `
                <h4 style="margin-bottom: 15px; color: #2d3748;">الكلمات المفتاحية المهمة:</h4>
                <div style="margin-bottom: 20px;">
                    ${data.keywords.map(keyword => `
                        <span class="keyword-badge">${keyword}</span>
                    `).join('')}
                </div>
                <div style="background: #e6fffa; padding: 15px; border-radius: 8px; border-right: 3px solid #38b2ac;">
                    <p style="color: #234e52; font-size: 14px;">
                        💡 <strong>نصيحة:</strong> تأكد من تضمين هذه الكلمات في سيرتك الذاتية، خاصة في قسم الخبرات والمهارات
                    </p>
                </div>
            `;
                    } catch (error) {
                        alert('حدث خطأ أثناء التحليل');
                    } finally {
                        this.disabled = false;
                        this.innerHTML = '<span>🔍</span><span>تحليل الكلمات المفتاحية</span>';
                    }
                });

                // Load Optimization Tips
                async function loadOptimizationTips() {
                    try {
                        const response = await fetch(`/cv/${cvId}/optimization-tips`);
                        const data = await response.json();

                        const tipsContainer = document.getElementById('optimization-tips').querySelector('div');
                        tipsContainer.innerHTML = data.tips.map(tip => `
                <div class="tip-card">
                    <div class="tip-icon">${tip.icon}</div>
                    <h3 class="tip-title">${tip.title}</h3>
                    <p class="tip-description">${tip.description}</p>
                </div>
            `).join('');
                    } catch (error) {
                        console.error('Failed to load tips:', error);
                    }
                }
            });
        </script>
    @endpush
@endsection

