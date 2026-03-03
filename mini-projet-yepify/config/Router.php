<?php
    class Router {
        public function __construct(){}
        public function handleRequest(array $get) : void
        {
            if(isset($_GET["route"])){
                if($_GET["route"] === "tarifs"){
                    $page = new PageController();
                    $page->tarifs();
                }
                else{
                    $page = new PageController();
                    $page->notFound();
                }
            }
            else{
                $page = new PageController();
                $page->home();
            }
        }
    }
?>