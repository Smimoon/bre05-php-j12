<?php
    class Router {
        public function __construct(){}
        public function handleRequest(array $get) : void
        {
            if(isset($_GET["route"])){
                if($_GET["route"] === "a-propos"){
                    $page = new PageController();
                    $page->about();
                }
                else if($_GET["route"] === "contact"){
                    $page = new PageController();
                    $page->contact();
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