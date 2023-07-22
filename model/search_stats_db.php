<?php
require_once "model/database.php";
require_once "model/db_functions.php";
require_once "util.php";

class SearchStatsDB {
    public static function countVisit(string $currentUrl, bool $wordsFound) {
        $db = Database::getDB();

        try {
            $db->query("UPDATE search_stats SET visits=visits+1 WHERE search='total'");

            if ($wordsFound) {
                if (!valueAlreadyStored($db, "search_stats", "search", $currentUrl)) {
                    storeValue($db, "search_stats", "search", $currentUrl);
                }
                incrementNumFieldValue($db, "search_stats", "search", "visits", $currentUrl);
            } else {
                self::storeUnrecognizedSearch($db, $currentUrl);
            }
        } catch (PDOException $e) {
            Database::displayError($e->getMessage());
        }
    }

    private static function storeUnrecognizedSearch($db, string $currentUrl) {
        if (!valueAlreadyStored($db, "search_stats_not_in_db", "search", $currentUrl)) {
            storeValue($db, "search_stats_not_in_db", "search", $currentUrl);
        }

        incrementNumFieldValue($db, "search_stats_not_in_db", "search", "visits", $currentUrl);
    }

    public static function getTotalVisits() {
        $db = Database::getDB();

        try {
            $totalVisitsResult = $db->query("SELECT visits FROM search_stats WHERE search='total'");
            $totalVisitsRow = $totalVisitsResult->fetch(PDO::FETCH_ASSOC);
            if ($totalVisitsRow !== false) {
                $totalVisits = $totalVisitsRow['visits'];
            } else {
                $totalVisits = "?";
            }
        } catch (PDOException $e) {
            $errorMessage = $e->getMessage();
            // echo $errorMessage;
            // file_put_contents('error.log', $errorMessage);
            error_log($errorMessage, 3, 'error.log');
            Database::displayError($e->getMessage());
        }

        return $totalVisits;
    }
}
