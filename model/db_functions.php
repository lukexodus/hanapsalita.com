<?php

require_once "model/database.php";
require_once "model/search_uri.php";

function valueAlreadyStored($db, $table, $column, $value) {
    $selectFromTableSQL = "SELECT * FROM $table WHERE ${column}=:val";
    $statement = $db->prepare($selectFromTableSQL);
    $statement->bindValue(":val", $value, PDO::PARAM_STR);
    $statement->execute();
    $foundRowArray = $statement->fetch(PDO::FETCH_ASSOC);
    $statement->closeCursor();
    if ($foundRowArray == false) {
        return false;
    }
    return true;
}

function storeValue($db, $table, $column, $value) {
    $insertValueSQL = "INSERT INTO ${table}(${column}) VALUES(:val)";
    $statement = $db->prepare($insertValueSQL);
    $statement->bindValue(":val", $value, PDO::PARAM_STR);
    $statement->execute();
    $statement->closeCursor();
}

function incrementNumFieldValue($db, $table, $column, $columnToBeIncremented, $value) {
    $incrementNumFieldSQL = "UPDATE ${table} SET ${columnToBeIncremented}=${columnToBeIncremented}+1 WHERE ${column}=:$column";
    $statement = $db->prepare($incrementNumFieldSQL);
    $statement->bindValue(":$column", $value, PDO::PARAM_STR);
    $statement->execute();
    $statement->closeCursor();
}  

function getRecords($table, $column, $value, $exclude, $limit, bool $getRowcount) {
    $db = Database::getDB();
    $excludeSQL = isset($exclude) ? " AND ${column} NOT LIKE :exclude ESCAPE '#'" : "";
    $limitSQL = isset($limit) ? " LIMIT ${limit}" : "";
    $selectFromTableSQL = "SELECT search FROM $table WHERE ${column} LIKE :val ESCAPE '#'${excludeSQL} ORDER BY visits DESC, search${limitSQL}";
    $statement = $db->prepare($selectFromTableSQL);
    $statement->bindValue(":val", $value, PDO::PARAM_STR);
    if (isset($exclude)) {
        $statement->bindValue(":exclude", $exclude, PDO::PARAM_STR);
    }
    $statement->execute();
    $foundRowArray = $statement->fetchAll(PDO::FETCH_ASSOC);
    $statement->closeCursor();
    if ($getRowcount) {
        $rowcount = $statement->rowCount();
        return [$foundRowArray, $rowcount];
    } else {
        return $foundRowArray;
    }
    
}

function getRecordsUseRegex($table, $column, $value, $exclude, $limit, bool $getRowcount, $orderBy) {
    require_once "search_uri.php";

    $db = Database::getDB();
    $excludeSQL = isset($exclude) ? " AND ${column} NOT REGEXP :exclude" : "";
    $limitSQL = isset($limit) ? " LIMIT ${limit}" : "";
    $orderBySQL = isset($orderBy) ? " ORDER BY ${orderBy}" : "";
    $selectFromTableSQL = "SELECT search FROM $table WHERE ${column} REGEXP :val${excludeSQL}${orderBySQL}${limitSQL}";
    $statement = $db->prepare($selectFromTableSQL);
    $statement->bindValue(":val", $value, PDO::PARAM_STR);
    if (isset($exclude)) {
        $statement->bindValue(":exclude", $exclude, PDO::PARAM_STR);
    }
    $statement->execute();
    $foundRowArray = $statement->fetchAll(PDO::FETCH_CLASS, "SearchUri");
    $statement->closeCursor();
    if ($getRowcount) {
        $rowcount = $statement->rowCount();
        return [$foundRowArray, $rowcount];
    } else {
        return $foundRowArray;
    }
    
}

function getPopularSearches(int $limit) {
    $db = Database::getDB();
    $selectFromTableSQL = "SELECT search FROM search_stats ORDER BY visits DESC, search LIMIT 1, $limit";
    $statement = $db->prepare($selectFromTableSQL);
    $statement->execute();
    $foundRowsArray = $statement->fetchAll(PDO::FETCH_CLASS, "SearchUri");
    $statement->closeCursor();
    return $foundRowsArray;
}