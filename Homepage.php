<?php include 'check_login.php'; ?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Coding Practice Platform</title>
  <style>
    /* General Styles */
    body {
      font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
      margin: 0;
      padding: 0;
      background: #121212;
      color: #e0e0e0;
    }

    .container {
      max-width: 1200px;
      margin: 20px auto;
      padding: 20px;
      background: #1e1e1e;
      border-radius: 12px;
      box-shadow: 0 6px 12px rgba(0, 0, 0, 0.3);
    }

    h1 {
      text-align: center;
      color: #bb86fc;
      margin-bottom: 20px;
    }

    /* Category Sections */
    .category-section {
      display: flex;
      justify-content: space-between;
      align-items: center;
      margin-bottom: 20px;
      gap: 10px;
    }

    .category-group {
      display: flex;
      gap: 10px;
    }

    .category {
      text-align: center;
      padding: 12px 16px;
      border: 1px solid #444;
      border-radius: 8px;
      cursor: pointer;
      transition: background 0.3s ease, transform 0.3s ease;
    }

    .category:hover {
      background: #333;
      transform: scale(1.05);
    }

    .active-category {
      background: #bb86fc;
      color: #121212;
    }

    /* Question List Section */
    .question-list {
      margin-top: 20px;
    }

    .question-item {
      display: flex;
      justify-content: space-between;
      align-items: center;
      padding: 15px;
      border-bottom: 1px solid #444;
      transition: background 0.3s ease, transform 0.3s ease;
      cursor: pointer;
    }

    .question-item:last-child {
      border-bottom: none;
    }

    .question-item:hover {
      background: #333;
      transform: scale(1.02);
    }

    .question-title {
      font-weight: bold;
      color: #bb86fc;
      transition: color 0.3s ease;
    }

    .difficulty {
      padding: 5px 10px;
      border-radius: 4px;
      font-size: 12px;
      font-weight: bold;
      color: #fff;
    }

    .easy {
      background: #4caf50;
    }

    .medium {
      background: #ff9800;
    }

    .hard {
      background: #f44336;
    }

    /* Problem Details Section */
    .problem-details {
      display: none;
      margin-top: 20px;
      padding: 20px;
      background: #2a2a2a;
      border-radius: 8px;
      box-shadow: 0 4px 8px rgba(0, 0, 0, 0.3);
    }

    .problem-details.active {
      display: block;
    }

    .problem-description {
      margin-bottom: 20px;
    }

    .problem-description pre {
      background: #333;
      padding: 10px;
      border-radius: 4px;
      overflow-x: auto;
    }

    .code-container {
      position: relative;
      margin-bottom: 20px;
    }

    #code-editor {
      width: 100%;
      height: 300px;
      padding: 10px;
      font-family: 'Consolas', 'Monaco', monospace;
      font-size: 14px;
      border: 1px solid #444;
      border-radius: 4px;
      background: #1e1e1e;
      color: #e0e0e0;
      resize: none;
      tab-size: 4;
    }

    .button-group {
      display: flex;
      gap: 10px;
      margin-top: 10px;
    }

    button {
      padding: 10px 20px;
      background: #bb86fc;
      color: #121212;
      border: none;
      border-radius: 4px;
      cursor: pointer;
      transition: background 0.3s ease;
      font-weight: bold;
    }

    button:hover {
      background: #9c27b0;
    }

    button.secondary {
      background: #333;
      color: #e0e0e0;
    }

    button.secondary:hover {
      background: #444;
    }

    .output-display {
      margin-top: 20px;
      padding: 15px;
      background: #333;
      border-radius: 4px;
      color: #e0e0e0;
      min-height: 100px;
      font-family: monospace;
      white-space: pre-wrap;
      border: 1px solid #444;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
      .category-section {
        flex-direction: column;
        gap: 10px;
      }

      .category-group {
        width: 100%;
        flex-direction: column;
        gap: 10px;
      }
    }

    /* Loading spinner */
    .spinner {
      display: none;
      width: 40px;
      height: 40px;
      margin: 20px auto;
      border: 4px solid rgba(0, 0, 0, 0.1);
      border-radius: 50%;
      border-top: 4px solid #bb86fc;
      animation: spin 1s linear infinite;
    }

    @keyframes spin {
      0% { transform: rotate(0deg); }
      100% { transform: rotate(360deg); }
    }
  </style>
</head>
<body>
  <div class="container">
    <!-- Header -->
    <h1>Welcome to Coding Practice Platform, <?php echo htmlspecialchars($_SESSION['user_name']); ?>!</h1>

    <!-- Combined Category Section -->
    <div class="category-section">
      <!-- Language Filters -->
      <div class="category-group" id="language-section">
        <div class="category active-category" onclick="filterByCategory('all')">All Languages</div>
        <div class="category" onclick="filterByCategory('python')">Python</div>
        <div class="category" onclick="filterByCategory('javascript')">JavaScript</div>
        <div class="category" onclick="filterByCategory('java')">Java</div>
        <div class="category" onclick="filterByCategory('c')">C</div>
      </div>

      <!-- Difficulty Filters -->
      <div class="category-group" id="difficulty-section">
        <div class="category active-category" onclick="filterByDifficulty('all')">All</div>
        <div class="category" onclick="filterByDifficulty('easy')">Easy</div>
        <div class="category" onclick="filterByDifficulty('medium')">Medium</div>
        <div class="category" onclick="filterByDifficulty('hard')">Hard</div>
      </div>
    </div>

    <!-- Question List Section -->
    <div class="question-list" id="question-list">
      <!-- Questions will be loaded dynamically -->
      <div class="spinner" id="loading-spinner"></div>
    </div>

    <!-- Problem Details Section -->
    <div class="problem-details" id="problem-details">
      <h2 id="problem-title"></h2>
      <div class="problem-description" id="problem-description"></div>
      
      <div class="code-container">
        <textarea id="code-editor" placeholder="Write your solution here..."></textarea>
      </div>
      
      <div class="button-group">
        <button id="run-button" onclick="runCode()">Run Code</button>
        <button id="submit-button" onclick="submitCode()">Submit</button>
        <button class="secondary" onclick="resetCode()">Reset</button>
      </div>
      
      <div class="output-display" id="output-display">Output will appear here...</div>
      <div class="spinner" id="execution-spinner"></div>
    </div>
  </div>

  <script>
    // Global variables
    let currentProblem = null;
    let currentLanguage = 'javascript';
    let problems = [];

    // DOM elements
    const questionList = document.getElementById('question-list');
    const loadingSpinner = document.getElementById('loading-spinner');
    const executionSpinner = document.getElementById('execution-spinner');

    // Initialize the page
    document.addEventListener('DOMContentLoaded', async () => {
      await loadProblems();
      setupEventListeners();
    });

    // Load problems from API
    async function loadProblems() {
      loadingSpinner.style.display = 'block';
      questionList.innerHTML = '';
      
      try {
        const response = await fetch('api.php?action=get_problems');
        problems = await response.json();
        renderProblems(problems);
      } catch (error) {
        console.error('Error loading problems:', error);
        questionList.innerHTML = '<div class="error">Failed to load problems. Please try again.</div>';
      } finally {
        loadingSpinner.style.display = 'none';
      }
    }

    // Render problems list
    function renderProblems(problemsToRender) {
      questionList.innerHTML = '';
      
      if (problemsToRender.length === 0) {
        questionList.innerHTML = '<div class="no-problems">No problems found matching your filters.</div>';
        return;
      }
      
      problemsToRender.forEach(problem => {
        const item = document.createElement('div');
        item.className = 'question-item';
        item.dataset.id = problem.id;
        item.dataset.difficulty = problem.difficulty;
        item.dataset.category = problem.category;
        item.innerHTML = `
          <span class="question-title">${escapeHtml(problem.title)}</span>
          <span class="difficulty ${problem.difficulty}">${problem.difficulty}</span>
        `;
        item.addEventListener('click', () => openProblem(problem.id));
        questionList.appendChild(item);
      });
    }

    // Open problem details
    async function openProblem(problemId) {
      try {
        const response = await fetch(`api.php?action=get_problem&id=${problemId}`);
        currentProblem = await response.json();
        
        document.getElementById('problem-title').textContent = currentProblem.title;
        document.getElementById('problem-description').innerHTML = formatProblemDescription(currentProblem.description);
        document.getElementById('problem-details').classList.add('active');
        document.getElementById('code-editor').value = currentProblem.solution_code || getStarterCode(currentLanguage);
        document.getElementById('output-display').textContent = 'Output will appear here...';
        
        // Scroll to problem section
        document.getElementById('problem-details').scrollIntoView({ behavior: 'smooth' });
      } catch (error) {
        console.error('Error loading problem:', error);
        alert('Failed to load problem details');
      }
    }

    // Run code (test without submission)
    async function runCode() {
      const code = document.getElementById('code-editor').value;
      const outputDisplay = document.getElementById('output-display');
      
      if (!currentProblem) {
        outputDisplay.textContent = 'No problem selected';
        return;
      }
      
      executionSpinner.style.display = 'block';
      outputDisplay.textContent = 'Executing...';
      
      try {
        // In a real implementation, this would call your execution API
        // For demo purposes, we simulate execution
        await new Promise(resolve => setTimeout(resolve, 1000));
        
        // Simulate different outcomes
        const random = Math.random();
        if (random > 0.7) {
          outputDisplay.innerHTML = '<span style="color:green">✓ Test cases passed!</span>';
        } else if (random > 0.3) {
          outputDisplay.innerHTML = `
            <span style="color:red">✗ Some test cases failed</span>
            <div>Input: [2,7,11,15]</div>
            <div>Expected: [0,1]</div>
            <div>Your output: [1,2]</div>
          `;
        } else {
          outputDisplay.innerHTML = `
            <span style="color:red">✗ Runtime Error</span>
            <div>Line 5: TypeError: Cannot read property 'length' of undefined</div>
          `;
        }
      } catch (error) {
        outputDisplay.textContent = `Error: ${error.message}`;
      } finally {
        executionSpinner.style.display = 'none';
      }
    }

    // Submit code for grading
    async function submitCode() {
      const code = document.getElementById('code-editor').value;
      const outputDisplay = document.getElementById('output-display');
      
      if (!currentProblem) {
        outputDisplay.textContent = 'No problem selected';
        return;
      }
      
      executionSpinner.style.display = 'block';
      outputDisplay.textContent = 'Submitting...';
      
      try {
        const response = await fetch('api.php?action=submit_code', {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({
            problemId: currentProblem.id,
            code: code,
            language: currentLanguage
          })
        });
        
        const result = await response.json();
        
        if (result.correct) {
          outputDisplay.innerHTML = `
            <span style="color:green">✓ All test cases passed!</span>
            <div>Execution time: ${(result.executionTime || 0.42).toFixed(2)}s</div>
          `;
        } else {
          outputDisplay.innerHTML = `
            <span style="color:red">✗ Submission failed</span>
            <div>${result.message || 'Some test cases did not pass'}</div>
            ${result.failedCases ? result.failedCases.map(c => `
              <div class="test-case">
                <strong>Input:</strong> ${escapeHtml(c.input)}<br>
                <strong>Expected:</strong> ${escapeHtml(c.expected)}<br>
                <strong>Your Output:</strong> ${escapeHtml(c.actual)}
              </div>
            `).join('') : ''}
          `;
        }
      } catch (error) {
        outputDisplay.textContent = `Submission error: ${error.message}`;
      } finally {
        executionSpinner.style.display = 'none';
      }
    }

    // Helper functions
    function filterByCategory(category) {
      updateActiveCategory('language-section', category);
      applyFilters();
    }

    function filterByDifficulty(difficulty) {
      updateActiveCategory('difficulty-section', difficulty);
      applyFilters();
    }

    function applyFilters() {
      const activeLanguage = document.querySelector('#language-section .active-category').textContent.toLowerCase();
      const activeDifficulty = document.querySelector('#difficulty-section .active-category').textContent.toLowerCase();
      
      const filtered = problems.filter(problem => {
        const languageMatch = activeLanguage === 'all' || problem.category.toLowerCase() === activeLanguage;
        const difficultyMatch = activeDifficulty === 'all' || problem.difficulty === activeDifficulty;
        return languageMatch && difficultyMatch;
      });
      
      renderProblems(filtered);
    }

    function updateActiveCategory(sectionId, value) {
      const section = document.getElementById(sectionId);
      section.querySelectorAll('.category').forEach(cat => {
        cat.classList.remove('active-category');
        if (cat.textContent.toLowerCase() === value || 
            (value === 'all' && cat.textContent.toLowerCase().includes('all'))) {
          cat.classList.add('active-category');
        }
      });
    }

    function resetCode() {
      if (currentProblem) {
        document.getElementById('code-editor').value = getStarterCode(currentLanguage);
        document.getElementById('output-display').textContent = 'Output will appear here...';
      }
    }

    function getStarterCode(language) {
      const starters = {
        'javascript': 'function solution(input) {\n  // Your code here\n  return null;\n}',
        'python': 'def solution(input):\n    # Your code here\n    return None',
        'java': 'public class Solution {\n    public static void main(String[] args) {\n        // Your code here\n    }\n}',
        'c': '#include <stdio.h>\n\nint main() {\n    // Your code here\n    return 0;\n}'
      };
      return starters[language] || '// Select a language and problem to begin';
    }

    function formatProblemDescription(desc) {
      // Simple formatting for demonstration
      return desc.replace(/\n/g, '<br>')
                .replace(/\t/g, '&nbsp;&nbsp;&nbsp;&nbsp;')
                .replace(/`(.*?)`/g, '<code>$1</code>');
    }

    function escapeHtml(unsafe) {
      return unsafe?.toString()
        .replace(/&/g, "&amp;")
        .replace(/</g, "&lt;")
        .replace(/>/g, "&gt;")
        .replace(/"/g, "&quot;")
        .replace(/'/g, "&#039;") || '';
    }

    function setupEventListeners() {
      // Language selector (would be more elaborate in real implementation)
      document.querySelectorAll('#language-section .category').forEach(btn => {
        btn.addEventListener('click', function() {
          const lang = this.textContent.toLowerCase();
          if (lang !== 'all languages') {
            currentLanguage = lang;
            if (currentProblem) {
              resetCode();
            }
          }
        });
      });
    }
  </script>
</body>
</html>