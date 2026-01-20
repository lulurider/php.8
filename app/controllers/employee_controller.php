<?php
require_once __DIR__ . '/../models/employee.php';

function handleEmployeeRequest()
{
    $action = $_GET['action'] ?? 'index';

    if ($action === 'store') {
        try {
            insertEmployee(
                $_POST['name'],
                $_POST['title'],
                $_POST['skills']
            );
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Database error: " . htmlspecialchars($e->getMessage());
            exit;
        }
        header("Location: index.php");
        exit;
    }

    if ($action === 'update') {
        try {
            updateEmployee(
                $_POST['id'],
                $_POST['name'],
                $_POST['title'],
                $_POST['skills']
            );
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Database error: " . htmlspecialchars($e->getMessage());
            exit;
        }
        header("Location: index.php");
        exit;
    }

    if ($action === 'delete') {
        try {
            deleteEmployee($_GET['id']);
        } catch (Throwable $e) {
            http_response_code(500);
            echo "Database error: " . htmlspecialchars($e->getMessage());
            exit;
        }
        header("Location: index.php");
        exit;
    }

    if ($action === 'edit') {
        return [
            'view' => 'employee.edit',
            'employee' => getEmployeeById($_GET['id'])
        ];
    }

    if ($action === 'create') {
        return ['view' => 'employee.create'];
    }

    $employees = getAllEmployees();
    $error = $GLOBALS['employee_error'] ?? null;

    return [
        'view' => 'employee.index',
        'employees' => $employees,
        'error' => $error,
    ];
}
