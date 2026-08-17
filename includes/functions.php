<?php

if (!function_exists("setting")) {

    function setting($key)
    {
        global $pdo;

        static $settings = null;

        if ($settings === null) {

            $stmt = $pdo->query("
                SELECT *
                FROM settings
                LIMIT 1
            ");

            $settings = $stmt->fetch(PDO::FETCH_ASSOC);

        }

        return $settings[$key] ?? "";
    }

}

if (!function_exists("limitWords")) {

    function limitWords($text, $limit = 20)
    {
        $words = explode(" ", strip_tags($text));

        if (count($words) <= $limit) {

            return implode(" ", $words);

        }

        return implode(" ", array_slice($words, 0, $limit)) . "...";
    }

}

if (!function_exists("activeMenu")) {

    function activeMenu($id)
    {
        return "#" . $id;
    }

}