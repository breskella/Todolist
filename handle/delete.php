<?php

use Classes\Session;
require_once '../inc/connection.php';
require_once '../App.php';

// لو فيه id جاي
if ($request->check($request->get("id"))) {

    $id = $request->get("id");

    // اتأكد إن الـ todo موجود
    $result = $conn->prepare("SELECT `title` FROM todo WHERE id = :id");
    $result->bindParam(":id", $id, PDO::PARAM_INT);
    $result->execute();
    $title = $result->fetch(PDO::FETCH_ASSOC);

    if ($title) {
        // لو موجود احذفه
        $result = $conn->prepare("DELETE FROM todo WHERE id = :id");
        $result->bindParam(":id", $id, PDO::PARAM_INT);
        $out = $result->execute();

        if ($out) {
            Session::set("success", "Deleted successfully");
            $request->redirect("../index.php");
        } else {
            Session::set("errors", ["Error while deleting"]);
            $request->redirect("../index.php");
        }
    } else {
        Session::set("errors", ["Not found"]);
        $request->redirect("../index.php");
    }
} else {
    $request->redirect("../index.php");
}
