<?php

use Classes\Session;
require_once '../inc/connection.php';
require_once '../App.php';

if($request->check($request->post("submit")) && $request->check($request->get("id"))){

    $id = $request->get("id");
    $title = $request->filter($request->post("title"));

    $validation->validate("title", $title, ["Required", "Str"]);
    $errors = $validation->getError();

    

    if(!$errors){ 
        $result = $conn->prepare("SELECT `title` FROM todo WHERE id = :id");
        $result->bindParam(":id", $id, PDO::PARAM_INT);
        $result->execute();
        $out = $result->fetch(PDO::FETCH_ASSOC);

        if(count($out) > 0){
            $result = $conn->prepare("UPDATE todo SET title = :title WHERE id = :id");
            $result->bindParam(":title", $title, PDO::PARAM_STR);
            $result->bindParam(":id", $id, PDO::PARAM_INT);
            $out = $result->execute();

            if($out){
                Session::set("success", "Title updated successfully");
                $request->redirect("../index.php");
            } else {
                Session::set("errors", ["Error while updating"]);
                $request->redirect("../edit.php?id=$id");
            }
        } else {
            Session::set("errors", ["Title not found"]);
            $request->redirect("../index.php");
        }
    }else {
        Session::set("errors", $errors);
         $request->redirect("../edit.php?id=$id");
    }
} else {
    $request->redirect("../index.php");
}
