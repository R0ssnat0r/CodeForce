<?php
header("Content-Type: application/json");
require_once 'db_connect.php';

$conn = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($conn->connect_error) die(json_encode(['error' => 'Database connection failed']));

$action = $_GET['action'] ?? '';

switch ($action) {
    case 'get_problems':
        $result = $conn->query("SELECT id, title, difficulty, category FROM problems");
        $problems = [];
        while ($row = $result->fetch_assoc()) {
            $problems[] = $row;
        }
        echo json_encode($problems);
        break;

    case 'get_problem':
        $id = intval($_GET['id']);
        $stmt = $conn->prepare("SELECT * FROM problems WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $problem = $stmt->get_result()->fetch_assoc();
        
        // Format the description with proper HTML
        $problem['description'] = nl2br(htmlspecialchars($problem['description']));
        echo json_encode($problem);
        break;

    case 'submit_code':
        session_start();
        $data = json_decode(file_get_contents('php://input'), true);
        $problemId = intval($data['problemId']);
        
        // Get problem test cases
        $problem = $conn->query("SELECT test_cases FROM problems WHERE id=$problemId")->fetch_assoc();
        $testCases = json_decode($problem['test_cases'], true);
        
        // In a real system, you would execute the code against test cases
        // For demo, we'll simulate some results
        $results = [];
        $allCorrect = true;
        
        foreach ($testCases as $i => $case) {
            $isCorrect = rand(0, 1); // Simulate 50% chance of being correct
            $results[] = [
                'input' => $case['input'],
                'expected' => $case['output'],
                'actual' => $isCorrect ? $case['output'] : 'wrong_output_'.($i+1),
                'correct' => $isCorrect
            ];
            if (!$isCorrect) $allCorrect = false;
        }
        
        // Store submission
        $stmt = $conn->prepare("INSERT INTO submissions (user_id, problem_id, code, language, is_correct) VALUES (?,?,?,?,?)");
        $stmt->bind_param("iissi", $_SESSION['user_id'], $problemId, $data['code'], $data['language'], $allCorrect);
        $stmt->execute();
        
        echo json_encode([
            'correct' => $allCorrect,
            'results' => $results,
            'message' => $allCorrect ? 'All test cases passed!' : 'Some test cases failed'
        ]);
        break;

    default:
        http_response_code(404);
        echo json_encode(['error' => 'Invalid action']);
}
?>