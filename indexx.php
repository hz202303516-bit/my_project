<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Derivatives Learning Tool</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        :root {
            --primary-color: #4a6fa5;
            --secondary-color: #166088;
            --accent-color: #17b890;
            --light-color: #f8f9fa;
            --dark-color: #343a40;
            --border-radius: 8px;
            --box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
        }
        
        body {
            background-color: #f5f7fb;
            color: var(--dark-color);
            line-height: 1.6;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        header {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 2rem 0;
            text-align: center;
            border-bottom-left-radius: var(--border-radius);
            border-bottom-right-radius: var(--border-radius);
            margin-bottom: 2rem;
            box-shadow: var(--box-shadow);
        }
        
        h1 {
            font-size: 2.8rem;
            margin-bottom: 0.5rem;
        }
        
        .subtitle {
            font-size: 1.2rem;
            opacity: 0.9;
            max-width: 800px;
            margin: 0 auto;
        }
        
        .topic-nav {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 10px;
            margin: 2rem 0;
        }
        
        .topic-btn {
            background: white;
            color: var(--primary-color);
            border: none;
            padding: 12px 24px;
            border-radius: 50px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
            box-shadow: var(--box-shadow);
        }
        
        .topic-btn:hover {
            background: var(--accent-color);
            color: white;
            transform: translateY(-3px);
        }
        
        .topic-btn.active {
            background: var(--accent-color);
            color: white;
        }
        
        .content-area {
            display: flex;
            flex-direction: column;
            gap: 2rem;
        }
        
        .topic-section {
            background: white;
            border-radius: var(--border-radius);
            padding: 2rem;
            box-shadow: var(--box-shadow);
            display: none;
        }
        
        .topic-section.active {
            display: block;
            animation: fadeIn 0.5s ease;
        }
        
        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }
        
        .section-title {
            color: var(--secondary-color);
            border-bottom: 3px solid var(--accent-color);
            padding-bottom: 0.5rem;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: center;
            gap: 10px;
        }
        
        .section-title i {
            font-size: 1.5rem;
        }
        
        .explanation {
            background-color: #f0f7ff;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-bottom: 2rem;
            border-left: 5px solid var(--primary-color);
        }
        
        .example-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 1.5rem;
            margin-top: 1.5rem;
        }
        
        .example-card {
            background: white;
            border-radius: var(--border-radius);
            padding: 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            border: 1px solid #eaeaea;
            transition: transform 0.3s ease;
        }
        
        .example-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }
        
        .example-title {
            color: var(--secondary-color);
            margin-bottom: 1rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .step {
            margin: 1rem 0;
            padding: 1rem;
            background-color: #f9f9f9;
            border-radius: var(--border-radius);
        }
        
        .step-number {
            display: inline-block;
            background-color: var(--accent-color);
            color: white;
            width: 28px;
            height: 28px;
            border-radius: 50%;
            text-align: center;
            line-height: 28px;
            margin-right: 10px;
            font-weight: bold;
        }
        
        .formula {
            font-family: 'Courier New', monospace;
            background-color: #f8f9fa;
            padding: 10px 15px;
            border-radius: var(--border-radius);
            margin: 1rem 0;
            border-left: 3px solid var(--accent-color);
            font-size: 1.1rem;
        }
        
        .math-expression {
            font-family: 'Cambria Math', serif;
            font-size: 1.2rem;
            margin: 0.5rem 0;
        }
        
        .practice-container {
            background-color: #e8f4fd;
            padding: 1.5rem;
            border-radius: var(--border-radius);
            margin-top: 2rem;
        }
        
        .practice-title {
            color: var(--secondary-color);
            margin-bottom: 1rem;
        }
        
        .practice-problem {
            margin: 1.5rem 0;
            padding: 1rem;
            background-color: white;
            border-radius: var(--border-radius);
        }
        
        .show-solution-btn {
            background-color: var(--primary-color);
            color: white;
            border: none;
            padding: 8px 16px;
            border-radius: var(--border-radius);
            cursor: pointer;
            margin-top: 10px;
            transition: background-color 0.3s ease;
        }
        
        .show-solution-btn:hover {
            background-color: var(--secondary-color);
        }
        
        .solution {
            display: none;
            margin-top: 15px;
            padding: 15px;
            background-color: #f9f9f9;
            border-radius: var(--border-radius);
            border-left: 4px solid var(--accent-color);
        }
        
        footer {
            text-align: center;
            margin-top: 3rem;
            padding: 2rem 0;
            color: var(--dark-color);
            border-top: 1px solid #ddd;
        }
        
        @media (max-width: 768px) {
            .topic-nav {
                flex-direction: column;
                align-items: center;
            }
            
            .topic-btn {
                width: 100%;
                max-width: 300px;
            }
            
            h1 {
                font-size: 2.2rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <div class="container">
            <h1><i class="fas fa-calculator"></i> Derivatives Learning Tool</h1>
            <p class="subtitle">By Michelle and Ivan </p>
        </div>
    </header>
    
    <div class="container">
        <nav class="topic-nav">
            <button class="topic-btn active" data-topic="function">Function & Derivative</button>
            <button class="topic-btn" data-topic="product">Product Rule</button>
            <button class="topic-btn" data-topic="quotient">Quotient Rule</button>
            <button class="topic-btn" data-topic="chain">Chain Rule</button>
            <button class="topic-btn" data-topic="maxmin">Maxima & Minima</button>
        </nav>
        
        <div class="content-area">
            <!-- Function & Derivative Section -->
            <section id="function" class="topic-section active">
                <h2 class="section-title"><i class="fas fa-function"></i> Function & Derivative Basics</h2>
                
                <div class="explanation">
                    <p><strong>Function:</strong> A relationship between inputs and outputs where each input has exactly one output.</p>
                    <p><strong>Derivative:</strong> Measures how a function changes as its input changes. It represents the slope of the tangent line at any point on the function's graph.</p>
                    <p><strong>Notation:</strong> The derivative of f(x) is written as f'(x) or df/dx.</p>
                </div>
                
                <div class="formula">Basic Derivative Rules:
                <br>• Power Rule: d/dx[xⁿ] = n·xⁿ⁻¹
                <br>• Constant Rule: d/dx[c] = 0
                <br>• Constant Multiple Rule: d/dx[c·f(x)] = c·f'(x)
                <br>• Sum/Difference Rule: d/dx[f(x) ± g(x)] = f'(x) ± g'(x)</div>
                
                <h3>Examples</h3>
                <div class="example-container">
                    <div class="example-card">
                        <h4 class="example-title">Example 1: Power Function</h4>
                        <p class="math-expression">Find the derivative of f(x) = 3x⁴</p>
                        <div class="step">
                            <span class="step-number">1</span> Apply the power rule: d/dx[xⁿ] = n·xⁿ⁻¹
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Multiply by the coefficient: 3 × d/dx[x⁴] = 3 × 4x³
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Simplify: f'(x) = 12x³
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 2: Polynomial Function</h4>
                        <p class="math-expression">Find the derivative of f(x) = 2x³ - 5x² + 7x - 4</p>
                        <div class="step">
                            <span class="step-number">1</span> Apply derivative to each term separately
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> d/dx[2x³] = 6x², d/dx[-5x²] = -10x, d/dx[7x] = 7, d/dx[-4] = 0
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Combine: f'(x) = 6x² - 10x + 7
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 3: Function with Fractional Exponent</h4>
                        <p class="math-expression">Find the derivative of f(x) = 4√x = 4x^(1/2)</p>
                        <div class="step">
                            <span class="step-number">1</span> Rewrite radical as exponent: √x = x^(1/2)
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Apply power rule: d/dx[4x^(1/2)] = 4 × (1/2)x^(-1/2)
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Simplify: f'(x) = 2x^(-1/2) = 2/√x
                        </div>
                    </div>
                </div>
                
                <div class="practice-container">
                    <h3 class="practice-title">Practice Problems</h3>
                    <div class="practice-problem">
                        <p>Find the derivative of f(x) = 5x³ - 2x² + 8x - 3</p>
                        <button class="show-solution-btn">Show Solution</button>
                        <div class="solution">
                            <p><strong>Solution:</strong></p>
                            <p>1. Apply derivative to each term: d/dx[5x³] = 15x², d/dx[-2x²] = -4x, d/dx[8x] = 8, d/dx[-3] = 0</p>
                            <p>2. Combine results: f'(x) = 15x² - 4x + 8</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Product Rule Section -->
            <section id="product" class="topic-section">
                <h2 class="section-title"><i class="fas fa-times-circle"></i> Product Rule</h2>
                
                <div class="explanation">
                    <p><strong>Product Rule:</strong> Used when differentiating the product of two functions.</p>
                    <p>If you have two functions multiplied together: f(x) = u(x) · v(x), then the derivative is:</p>
                </div>
                
                <div class="formula">Product Rule Formula: d/dx[u·v] = u'·v + u·v'</div>
                
                <h3>Examples</h3>
                <div class="example-container">
                    <div class="example-card">
                        <h4 class="example-title">Example 1: Basic Product</h4>
                        <p class="math-expression">Find the derivative of f(x) = (x² + 1)(3x - 2)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify u = x² + 1 and v = 3x - 2
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find u' = 2x and v' = 3
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply product rule: f'(x) = u'v + uv' = (2x)(3x-2) + (x²+1)(3)
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Simplify: f'(x) = 6x² - 4x + 3x² + 3 = 9x² - 4x + 3
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 2: With Exponential</h4>
                        <p class="math-expression">Find the derivative of f(x) = eˣ · sin(x)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify u = eˣ and v = sin(x)
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find u' = eˣ and v' = cos(x)
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply product rule: f'(x) = u'v + uv' = eˣ·sin(x) + eˣ·cos(x)
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Factor: f'(x) = eˣ(sin(x) + cos(x))
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 3: Three Functions</h4>
                        <p class="math-expression">Find the derivative of f(x) = x·ln(x)·cos(x)</p>
                        <div class="step">
                            <span class="step-number">1</span> Apply product rule twice or group: Let u = x·ln(x) and v = cos(x)
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> First find u' for u = x·ln(x): u' = 1·ln(x) + x·(1/x) = ln(x) + 1
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> v' = -sin(x)
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Apply product rule: f'(x) = u'v + uv' = (ln(x)+1)cos(x) + (x·ln(x))(-sin(x))
                        </div>
                    </div>
                </div>
                
                <div class="practice-container">
                    <h3 class="practice-title">Practice Problems</h3>
                    <div class="practice-problem">
                        <p>Find the derivative of f(x) = (x³ + 2x)(x² - 5)</p>
                        <button class="show-solution-btn">Show Solution</button>
                        <div class="solution">
                            <p><strong>Solution:</strong></p>
                            <p>1. Let u = x³ + 2x, v = x² - 5</p>
                            <p>2. u' = 3x² + 2, v' = 2x</p>
                            <p>3. Apply product rule: f'(x) = (3x²+2)(x²-5) + (x³+2x)(2x)</p>
                            <p>4. Expand: = (3x⁴ - 15x² + 2x² - 10) + (2x⁴ + 4x²)</p>
                            <p>5. Simplify: f'(x) = 5x⁴ - 9x² - 10</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Quotient Rule Section -->
            <section id="quotient" class="topic-section">
                <h2 class="section-title"><i class="fas fa-divide"></i> Quotient Rule</h2>
                
                <div class="explanation">
                    <p><strong>Quotient Rule:</strong> Used when differentiating the quotient (division) of two functions.</p>
                    <p>If you have two functions divided: f(x) = u(x) / v(x), then the derivative is:</p>
                </div>
                
                <div class="formula">Quotient Rule Formula: d/dx[u/v] = (u'·v - u·v') / v²</div>
                
                <h3>Examples</h3>
                <div class="example-container">
                    <div class="example-card">
                        <h4 class="example-title">Example 1: Basic Quotient</h4>
                        <p class="math-expression">Find the derivative of f(x) = (x² + 1)/(x - 3)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify u = x² + 1 and v = x - 3
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find u' = 2x and v' = 1
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply quotient rule: f'(x) = (u'v - uv')/v² = [(2x)(x-3) - (x²+1)(1)]/(x-3)²
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Simplify numerator: (2x² - 6x - x² - 1)/(x-3)² = (x² - 6x - 1)/(x-3)²
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 2: Trigonometric Function</h4>
                        <p class="math-expression">Find the derivative of f(x) = sin(x)/cos(x) = tan(x)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify u = sin(x) and v = cos(x)
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find u' = cos(x) and v' = -sin(x)
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply quotient rule: f'(x) = (cos(x)·cos(x) - sin(x)·(-sin(x)))/cos²(x)
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Simplify: (cos²(x) + sin²(x))/cos²(x) = 1/cos²(x) = sec²(x)
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 3: Rational Function</h4>
                        <p class="math-expression">Find the derivative of f(x) = (2x³ - x)/(x² + 4)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify u = 2x³ - x and v = x² + 4
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find u' = 6x² - 1 and v' = 2x
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply quotient rule: f'(x) = [(6x²-1)(x²+4) - (2x³-x)(2x)]/(x²+4)²
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Expand numerator: (6x⁴+24x²-x²-4) - (4x⁴-2x²) = 2x⁴+25x²-4
                        </div>
                        <div class="step">
                            <span class="step-number">5</span> Final: f'(x) = (2x⁴ + 25x² - 4)/(x² + 4)²
                        </div>
                    </div>
                </div>
                
                <div class="practice-container">
                    <h3 class="practice-title">Practice Problems</h3>
                    <div class="practice-problem">
                        <p>Find the derivative of f(x) = (3x² - 2)/(x + 1)</p>
                        <button class="show-solution-btn">Show Solution</button>
                        <div class="solution">
                            <p><strong>Solution:</strong></p>
                            <p>1. Let u = 3x² - 2, v = x + 1</p>
                            <p>2. u' = 6x, v' = 1</p>
                            <p>3. Apply quotient rule: f'(x) = [(6x)(x+1) - (3x²-2)(1)]/(x+1)²</p>
                            <p>4. Simplify numerator: (6x²+6x - 3x²+2)/(x+1)² = (3x²+6x+2)/(x+1)²</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Chain Rule Section -->
            <section id="chain" class="topic-section">
                <h2 class="section-title"><i class="fas fa-link"></i> Chain Rule</h2>
                
                <div class="explanation">
                    <p><strong>Chain Rule:</strong> Used when differentiating composite functions (functions within functions).</p>
                    <p>If you have a composite function: f(x) = g(h(x)), then the derivative is:</p>
                </div>
                
                <div class="formula">Chain Rule Formula: d/dx[g(h(x))] = g'(h(x)) · h'(x)</div>
                
                <h3>Examples</h3>
                <div class="example-container">
                    <div class="example-card">
                        <h4 class="example-title">Example 1: Power of a Function</h4>
                        <p class="math-expression">Find the derivative of f(x) = (3x² + 2x)⁵</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify outer function: g(u) = u⁵ where u = 3x² + 2x
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find g'(u) = 5u⁴ and u' = 6x + 2
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply chain rule: f'(x) = g'(u)·u' = 5(3x²+2x)⁴·(6x+2)
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 2: Exponential Composite</h4>
                        <p class="math-expression">Find the derivative of f(x) = e^(2x³)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify outer function: g(u) = eᵘ where u = 2x³
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find g'(u) = eᵘ and u' = 6x²
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply chain rule: f'(x) = eᵘ·u' = e^(2x³)·6x² = 6x²e^(2x³)
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 3: Trigonometric Composite</h4>
                        <p class="math-expression">Find the derivative of f(x) = sin(3x² + 1)</p>
                        <div class="step">
                            <span class="step-number">1</span> Identify outer function: g(u) = sin(u) where u = 3x² + 1
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Find g'(u) = cos(u) and u' = 6x
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Apply chain rule: f'(x) = cos(u)·u' = cos(3x²+1)·6x = 6x·cos(3x²+1)
                        </div>
                    </div>
                </div>
                
                <div class="practice-container">
                    <h3 class="practice-title">Practice Problems</h3>
                    <div class="practice-problem">
                        <p>Find the derivative of f(x) = √(x³ + 2x) = (x³ + 2x)^(1/2)</p>
                        <button class="show-solution-btn">Show Solution</button>
                        <div class="solution">
                            <p><strong>Solution:</strong></p>
                            <p>1. Let u = x³ + 2x, then f(x) = u^(1/2)</p>
                            <p>2. f'(x) = (1/2)u^(-1/2) · u'</p>
                            <p>3. u' = 3x² + 2</p>
                            <p>4. So f'(x) = (1/2)(x³+2x)^(-1/2) · (3x²+2) = (3x²+2)/(2√(x³+2x))</p>
                        </div>
                    </div>
                </div>
            </section>
            
            <!-- Maxima & Minima Section -->
            <section id="maxmin" class="topic-section">
                <h2 class="section-title"><i class="fas fa-chart-line"></i> Maxima & Minima</h2>
                
                <div class="explanation">
                    <p><strong>Maximum/Minimum (Extrema):</strong> The highest and lowest points of a function, either locally (in a specific region) or globally (over the entire domain).</p>
                    <p><strong>Local Maximum:</strong> A point where the function value is higher than all nearby points.</p>
                    <p><strong>Local Minimum:</strong> A point where the function value is lower than all nearby points.</p>
                    <p><strong>Finding Extrema:</strong> Set the derivative equal to zero (critical points), then test to determine if they are maxima, minima, or neither.</p>
                </div>
                
                <h3>Examples</h3>
                <div class="example-container">
                    <div class="example-card">
                        <h4 class="example-title">Example 1: Quadratic Function</h4>
                        <p class="math-expression">Find the maximum/minimum of f(x) = x² - 4x + 3</p>
                        <div class="step">
                            <span class="step-number">1</span> Find derivative: f'(x) = 2x - 4
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Set derivative to zero: 2x - 4 = 0 → x = 2
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Test values: f'(1) = -2 (negative), f'(3) = 2 (positive)
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Since derivative changes from negative to positive at x=2, this is a minimum
                        </div>
                        <div class="step">
                            <span class="step-number">5</span> Find minimum value: f(2) = 2² - 4(2) + 3 = -1
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 2: Cubic Function</h4>
                        <p class="math-expression">Find the maxima/minima of f(x) = x³ - 3x² + 2</p>
                        <div class="step">
                            <span class="step-number">1</span> Find derivative: f'(x) = 3x² - 6x
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Set derivative to zero: 3x(x - 2) = 0 → x = 0 or x = 2
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Test intervals: 
                            <br>• For x < 0: f'(-1) = 9 > 0 (increasing)
                            <br>• For 0 < x < 2: f'(1) = -3 < 0 (decreasing)
                            <br>• For x > 2: f'(3) = 9 > 0 (increasing)
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> x=0: increasing to decreasing → local maximum, f(0)=2
                            <br>x=2: decreasing to increasing → local minimum, f(2)=-2
                        </div>
                    </div>
                    
                    <div class="example-card">
                        <h4 class="example-title">Example 3: Applied Problem</h4>
                        <p class="math-expression">Find dimensions of a rectangle with perimeter 100m that maximizes area</p>
                        <div class="step">
                            <span class="step-number">1</span> Let length = x, width = y. Perimeter: 2x+2y=100 → y=50-x
                        </div>
                        <div class="step">
                            <span class="step-number">2</span> Area: A = x·y = x(50-x) = 50x - x²
                        </div>
                        <div class="step">
                            <span class="step-number">3</span> Find derivative: A' = 50 - 2x
                        </div>
                        <div class="step">
                            <span class="step-number">4</span> Set to zero: 50 - 2x = 0 → x = 25
                        </div>
                        <div class="step">
                            <span class="step-number">5</span> Second derivative: A'' = -2 < 0, so x=25 gives maximum
                        </div>
                        <div class="step">
                            <span class="step-number">6</span> Dimensions: x=25m, y=25m (a square maximizes area for given perimeter)
                        </div>
                    </div>
                </div>
                
                <div class="practice-container">
                    <h3 class="practice-title">Practice Problems</h3>
                    <div class="practice-problem">
                        <p>Find the local maxima and minima of f(x) = 2x³ - 9x² + 12x - 3</p>
                        <button class="show-solution-btn">Show Solution</button>
                        <div class="solution">
                            <p><strong>Solution:</strong></p>
                            <p>1. f'(x) = 6x² - 18x + 12 = 6(x² - 3x + 2) = 6(x-1)(x-2)</p>
                            <p>2. Set f'(x)=0: x=1 or x=2</p>
                            <p>3. Test intervals:</p>
                            <p>• x < 1: f'(0)=12 > 0 (increasing)</p>
                            <p>• 1 < x < 2: f'(1.5) = -1.5 < 0 (decreasing)</p>
                            <p>• x > 2: f'(3)=12 > 0 (increasing)</p>
                            <p>4. x=1: increasing to decreasing → local maximum, f(1)=2</p>
                            <p>5. x=2: decreasing to increasing → local minimum, f(2)=1</p>
                        </div>
                    </div>
                </div>
            </section>
        </div>
    </div>
    
    <footer>
        <div class="container">
            <p>Derivatives Learning Tool | Created for Educational Purposes</p>
            <p>Master calculus one derivative at a time!</p>
        </div>
    </footer>

    <script>
        // Topic navigation functionality
        const topicButtons = document.querySelectorAll('.topic-btn');
        const topicSections = document.querySelectorAll('.topic-section');
        
        topicButtons.forEach(button => {
            button.addEventListener('click', () => {
                // Remove active class from all buttons and sections
                topicButtons.forEach(btn => btn.classList.remove('active'));
                topicSections.forEach(section => section.classList.remove('active'));
                
                // Add active class to clicked button
                button.classList.add('active');
                
                // Show corresponding section
                const topicId = button.getAttribute('data-topic');
                document.getElementById(topicId).classList.add('active');
            });
        });
        
        // Show/hide solution functionality
        const solutionButtons = document.querySelectorAll('.show-solution-btn');
        
        solutionButtons.forEach(button => {
            button.addEventListener('click', () => {
                const solution = button.nextElementSibling;
                
                if (solution.style.display === 'block') {
                    solution.style.display = 'none';
                    button.textContent = 'Show Solution';
                } else {
                    solution.style.display = 'block';
                    button.textContent = 'Hide Solution';
                }
            });
        });
        
        // Add some interactive math expressions rendering (simplified for this example)
        document.addEventListener('DOMContentLoaded', function() {
            // This is a simplified version - in a real app you might use MathJax or KaTeX
            const mathExpressions = document.querySelectorAll('.math-expression');
            
            mathExpressions.forEach(expr => {
                // Replace common math notation with slightly better formatting
                let text = expr.innerHTML;
                text = text.replace(/\^(\d+)/g, '<sup>$1</sup>');
                text = text.replace(/e\^x/g, 'e<sup>x</sup>');
                text = text.replace(/√/g, '&radic;');
                expr.innerHTML = text;
            });
        });
    </script>
</body>
</html>