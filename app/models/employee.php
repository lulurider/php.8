<?php
require_once __DIR__ . '/../../db.php';

function getAllEmployees()
{
    global $pdo;
    try {
        return $pdo->query("SELECT * FROM employees")
            ->fetchAll(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        // e.g. table doesn't exist yet -> avoid HTTP 500 and show a helpful message in the UI
        $GLOBALS['employee_error'] = $e->getMessage();
        return [];
    }
}

function getEmployeeById($id)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("SELECT * FROM employees WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC);
    } catch (PDOException $e) {
        $GLOBALS['employee_error'] = $e->getMessage();
        return null;
    }
}

function insertEmployee($name, $title, $skills)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("INSERT INTO employees (name, title, skills) VALUES (?, ?, ?)");
        $stmt->execute([$name, $title, $skills]);
    } catch (PDOException $e) {
        $GLOBALS['employee_error'] = $e->getMessage();
        throw $e;
    }
}

function updateEmployee($id, $name, $title, $skills)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("UPDATE employees SET name = ?, title = ?, skills = ? WHERE id = ?");
        $stmt->execute([$name, $title, $skills, $id]);
    } catch (PDOException $e) {
        $GLOBALS['employee_error'] = $e->getMessage();
        throw $e;
    }
}

function deleteEmployee($id)
{
    global $pdo;
    try {
        $stmt = $pdo->prepare("DELETE FROM employees WHERE id = ?");
        $stmt->execute([$id]);
    } catch (PDOException $e) {
        $GLOBALS['employee_error'] = $e->getMessage();
        throw $e;
    }
}
