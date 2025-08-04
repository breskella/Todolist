<?php
use Classes\Session;
require_once '../App.php';
require_once '../inc/connection.php';

if ($request->check($request->get("id")) && $request->check($request->get("status"))) {
    $id = $request->get("id");
    $status = $request->get("status");

    // تحقق من أن الحالة المطلوبة صحيحة
    $allowed_statuses = ['doing', 'done'];
    if (!in_array($status, $allowed_statuses)) {
        Session::set("errors", ["Invalid status"]);
        $request->redirect("../index.php");
    }

    // تأكدي أن المهمة موجودة
    $result = $conn->prepare("SELECT `title` FROM todo WHERE id = :id");
    $result->bindParam(":id", $id, PDO::PARAM_INT);
    $result->execute();
    $title = $result->fetch(PDO::FETCH_ASSOC);

    if ($title) {
        // تحديث الحالة حسب المطلوب
        $update = $conn->prepare("UPDATE todo SET `status` = :status WHERE id = :id");
        $update->bindParam(":status", $status);
        $update->bindParam(":id", $id, PDO::PARAM_INT);
        $out = $update->execute();

        if ($out) {
            Session::set("success", "Status updated to $status successfully");
            $request->redirect("../index.php");
        } else {
            Session::set("errors", ["Error while updating status"]);
            $request->redirect("../index.php");
        }
    } else {
        Session::set("errors", ["Task not found"]);
        $request->redirect("../index.php");
    }
} else {
    $request->redirect("../index.php");
}
