<?php
require_once "model/database.php";
require_once "model/db_functions.php";
require_once "util.php";

class WordsDB {
    public static function getWordsByParts(string $language, string $startWith, string $contain, string $endIn, string $startWithInputted, string $containInputted, string $endInInputted) {
        $db = Database::getDB();

        switch ($language)
        {
            case "tagalog":
                $langLetter = 1;
                break;
            case "cebuano":
                $langLetter = 2;
                break;
            case "ilocano":
                $langLetter = 3;
                break;
            case "hiligaynon":
                $langLetter = 4;
                break;
        }

        $strict = false;
        $argsNum = 0;
        if ($startWithInputted) {
            ++$argsNum;
            $strict = (str_contains($startWith, "-")) || (str_contains($startWith, "'")) ? true : $strict;
        }
        if ($containInputted) {
            ++$argsNum;
            $strict = (str_contains($contain, "-")) || (str_contains($contain, "'")) ? true : $strict;
        }
        if ($endInInputted) {
            ++$argsNum;
            $strict = (str_contains($endIn, "-")) || (str_contains($endIn, "'")) ? true : $strict;
            }
        
        if (!$strict) {
            if ($startWithInputted) {$startWith = purifyWord($startWith);}
            if ($containInputted) {$contain = purifyWord($contain);}
            if ($endInInputted) {$endIn = purifyWord($endIn);}
        }

        $keywordColumn = $strict ? "keyword_strict" : "keyword_not_strict";

        try {
            if ($argsNum === 1) {
                if ($startWithInputted) {$queryString = "${startWith}%";}
                elseif ($containInputted) {$queryString = "%${contain}%";}
                elseif ($endInInputted) {$queryString = "%${endIn}";}
                $getWordsSQL = "SELECT word, lang, `length`, category, verb_base_form FROM words WHERE lang=:lang AND ${keywordColumn} LIKE :queryString ORDER BY `length` DESC, word";
                $statement = $db->prepare($getWordsSQL);
                $statement->bindValue(":queryString", $queryString, PDO::PARAM_STR);
                $statement->bindValue(":lang", $langLetter, PDO::PARAM_STR);
            }
            elseif ($argsNum === 2) {
                if ($startWithInputted) {
                    $queryString = "${startWith}%";
                    if ($containInputted) {$queryString2nd = "%${contain}%";}
                    elseif ($endInInputted) {$queryString2nd = "%${endIn}";}
                } else {$queryString = "%${contain}%"; $queryString2nd = "%${endIn}";}
                $getWordsSQL = "SELECT word, lang, `length`, category, verb_base_form FROM words WHERE lang=:lang AND ${keywordColumn} LIKE :queryString AND id IN (SELECT id FROM words WHERE lang=:lang AND ${keywordColumn} LIKE :queryString2nd) ORDER BY `length` DESC, word";
                $statement = $db->prepare($getWordsSQL);
                $statement->bindValue(":queryString", $queryString, PDO::PARAM_STR);
            $statement->bindValue(":queryString2nd", $queryString2nd, PDO::PARAM_STR);
                $statement->bindValue(":lang", $langLetter, PDO::PARAM_STR);
                $statement->bindValue(":lang", $langLetter, PDO::PARAM_STR);
            }
            elseif ($argsNum === 3) {
                $queryString = "${startWith}%";
                $queryString2nd = "%${contain}%";
                $queryString3rd = "%${endIn}";
                $getWordsSQL = "SELECT word, lang, `length`, category, verb_base_form FROM words WHERE lang=:lang AND ${keywordColumn} LIKE :queryString AND id IN (SELECT id FROM words WHERE lang=:lang AND ${keywordColumn} LIKE :queryString2nd AND id IN (SELECT id FROM words WHERE lang=:lang AND ${keywordColumn} LIKE :queryString3rd)) ORDER BY `length` DESC, word";
                $statement = $db->prepare($getWordsSQL);
                $statement->bindValue(":queryString", $queryString, PDO::PARAM_STR);
                $statement->bindValue(":queryString2nd", $queryString2nd, PDO::PARAM_STR);
                $statement->bindValue(":queryString3rd", $queryString3rd, PDO::PARAM_STR);
                $statement->bindValue(":lang", $langLetter, PDO::PARAM_STR);
                $statement->bindValue(":lang", $langLetter, PDO::PARAM_STR);
                $statement->bindValue(":lang", $langLetter, PDO::PARAM_STR);
            }

            $statement->execute();
            $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
            $statement->closeCursor();

            return $rows;
        } catch (PDOException $e) {
            Database::displayError($e->getMessage());
        }
    }

    public static function unscrambleWord(int $langNum, string $query) {
        require_once "word.php";

        $db = Database::getDB();
        $query = cleanWord($query);
        $splitParts = str_split($query);
        sort($splitParts);
        $queryAlphaSorted = implode('', $splitParts);
        $queryAlphaSortedNoDuplicates = implode('', array_unique($splitParts));

        $strict = str_contains($query, "-") || str_contains($query, "'");
        $columnName = $strict ? "alpha_sorted_strict" : "alpha_sorted_not_strict";
        $columnNameNoDuplicates = $strict ? "alpha_sorted_no_duplicates_strict" : "alpha_sorted_no_duplicates_not_strict";

        try {
            $getWordsFromAlphaSortedSQL = "SELECT word, lang, `length`, category, verb_base_form FROM words WHERE lang=:lang AND ${columnName}=:queryAlphaSorted ORDER BY length DESC, word";
            $statement = $db->prepare($getWordsFromAlphaSortedSQL);
            $statement->bindValue(":queryAlphaSorted", $queryAlphaSorted, PDO::PARAM_STR);
            $statement->bindValue(":lang", $langNum, PDO::PARAM_INT);
            $statement->execute();
            $wordRecords = $statement->fetchAll(PDO::FETCH_CLASS, "Word");
            $statement->closeCursor();

            $getWordsByAlphaSortedSQL = "SELECT word, lang, `length`, category, verb_base_form FROM words WHERE lang=:lang AND ${columnNameNoDuplicates}=:queryAlphaSortedNoDuplicates ORDER BY length DESC, word";
            $statement = $db->prepare($getWordsByAlphaSortedSQL);
            $statement->bindValue(":queryAlphaSortedNoDuplicates", $queryAlphaSortedNoDuplicates, PDO::PARAM_STR);
            $statement->bindValue(":lang", $langNum, PDO::PARAM_INT);
            $statement->execute();
            $wordRecordsNoDuplicates = $statement->fetchAll(PDO::FETCH_CLASS, "Word");
            $statement->closeCursor();

            return array($wordRecords, $wordRecordsNoDuplicates);
        } catch (PDOException $e) {
            Database::displayError($e->getMessage());
        }
    }

    public static function findMissingLetters(int $langNum, string $query) {
        $db = Database::getDB();
        $query = str_replace("~", "_", $query);
        $query = str_replace("*", "%", $query);
        $strict = str_contains($query, "-") || str_contains($query, "'");
        $columnName = $strict ? "keyword_strict" : "keyword_not_strict";

        try {
            $getWordsWithWildcardsSQL = "SELECT word, lang, `length`, category, verb_base_form FROM words WHERE lang=:lang AND $columnName LIKE :query ORDER BY length DESC, word";
            $statement = $db->prepare($getWordsWithWildcardsSQL);
            $statement->bindValue(":query", $query, PDO::PARAM_STR);
            $statement->bindValue(":lang", $langNum, PDO::PARAM_INT);
            $statement->execute();
            $rows = $statement->fetchAll(PDO::FETCH_ASSOC);
            $statement->closeCursor();

            return $rows;
        } catch (PDOException $e) {
            Database::displayError($e->getMessage());
        }
    }
}
