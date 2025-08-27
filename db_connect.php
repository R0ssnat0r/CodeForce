<?php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'coding_platform');

// Test case example for database:
/*
INSERT INTO problems (title, description, difficulty, category, test_cases, solution_code)
VALUES (
    'Two Sum',
    'Given an array...', 
    'easy', 
    'algorithms',
    '[
        {"input": "[2,7,11,15]\n9", "output": "[0,1]"},
        {"input": "[3,2,4]\n6", "output": "[1,2]"}
    ]',
    'function twoSum(nums, target) {\n  // Solution code\n}'
);
*/