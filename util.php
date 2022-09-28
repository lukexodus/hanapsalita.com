<?php
if (!function_exists('str_starts_with')) {
    function str_starts_with($haystack, $needle) {
        return (string)$needle !== '' && strncmp($haystack, $needle, strlen($needle)) === 0;
    }
}


if (!function_exists('str_ends_with')) {
    function str_ends_with($haystack, $needle) {
        return $needle !== '' && substr($haystack, -strlen($needle)) === (string)$needle;
    }
}


if (!function_exists('str_contains')) {
    function str_contains($haystack, $needle) {
        return $needle !== '' && mb_strpos($haystack, $needle) !== false;
    }
}


function cleanWord(string $query): string
{
    return preg_replace("/[^a-z\-']/i", "", $query);
}


function cleanWordAllowWildcard(string $query): string
{
    return preg_replace("/[^a-z\-'~*]/i", "", $query);
}


function purifyWord(string $query): string
{
    return preg_replace("/[^a-z]/i", "", $query);
}


function wrapWithCaretDollar(string $string) {
    return "^" . $string . "$";
}


function getSublists(string $requestUri, $argsNum, $startWith, $contain, $endIn, $startWithNotNull, $containNotNull, $endInNotNull)
{
    $limit = 18;
    $targetCharsRegex = "[a-z\-']";
    // $targetCharsRegexZeroToOne = "[a-z\-']{0,1}";
    $targetCharsRegexZeroToNum = "[a-z\-']{0,2}";
    $targetCharsRegexAtLeastOne = "[a-z\-']+";
    $tableName = "search_stats";
    $columnName = "search";

    if (isset($argsNum)) {
        if ($argsNum === 1) {
            if ($startWithNotNull) {
                return getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($requestUri .= $targetCharsRegex), null, null, false, null);
            } elseif ($containNotNull) {
                if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_contain_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
                    $extendBefore = $matches[1] . $targetCharsRegex . $contain;
                    $extendAfter = $matches[1] . $contain . $targetCharsRegex;
                    $records1 = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($extendBefore), null, null, false, null);
                    $records2 = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($extendAfter), null, null, false, null);
                    return array_merge($records2, $records1);
                }
            } elseif ($endInNotNull) {
                if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_end_in_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
                    $extendBefore = $matches[1] . $targetCharsRegex . $endIn;
                    return getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($extendBefore), null, null, false, null);
                }
            }
        } elseif ($argsNum === 2) {
            if ($startWithNotNull && $containNotNull) {
                if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_start_with_)(${targetCharsRegexAtLeastOne})(_contain_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
                    $firstPart = $matches[1];
                    $secondPart = $matches[4];
                    $searchRegex = $firstPart . $targetCharsRegexAtLeastOne . $secondPart . $targetCharsRegexAtLeastOne;
                    $records = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($searchRegex), null, null, false, "RAND()");

                    $recordsSorted = [];
                    $regexList = ["/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}$/", "/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexAtLeastOne}$/", "/^${firstPart}${targetCharsRegexAtLeastOne}${secondPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}$/"];

                    $added = 0;
                    foreach ($records as $record) {
                        if ($added < $limit) {
                            foreach ($regexList as $regex) {
                                if (preg_match($regex, $record->search)) {
                                    $recordsSorted[] = $record;
                                    ++$added;
                                    break;
                                }
                            }
                        }
                    }
                    if ($added < $limit) {
                        $recordsRemained = array_diff($records, $recordsSorted);
                        $recordsSorted = array_merge($recordsSorted, array_slice($recordsRemained, 0, $limit - $added));
                    }

                    if ($recordsSorted) {
                        return $recordsSorted;
                    } else {
                        return array_slice($recordsSorted, 0, $limit);
                    }
                }
            } elseif ($startWithNotNull && $endInNotNull) {
                if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_start_with_)(${targetCharsRegexAtLeastOne})(_end_in_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
                    $firstPart = $matches[1];
                    $secondPart = $matches[4];
                    $searchRegex = $firstPart . $targetCharsRegexAtLeastOne . $secondPart . $targetCharsRegexAtLeastOne;
                    $records = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($searchRegex), null, null, false, "RAND()");

                    $recordsSorted = [];
                    $regexList = ["/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexZeroToNum}${endIn}$/", "/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexAtLeastOne}$/", "/^${firstPart}${targetCharsRegexAtLeastOne}${secondPart}${targetCharsRegexZeroToNum}${endIn}$/"];

                    $added = 0;
                    foreach ($records as $record) {
                        if ($added < $limit) {
                            foreach ($regexList as $regex) {
                                if (preg_match($regex, $record->search)) {
                                    $recordsSorted[] = $record;
                                    ++$added;
                                    break;
                                }
                            }
                        }
                    }
                    if ($added < $limit) {
                        $recordsRemained = array_diff($records, $recordsSorted);
                        $recordsSorted = array_merge($recordsSorted, array_slice($recordsRemained, 0, $limit - $added));
                    }

                    if ($recordsSorted) {
                        return $recordsSorted;
                    } else {
                        return array_slice($recordsSorted, 0, $limit);
                    }
                }
            } elseif ($containNotNull && $endInNotNull) {
                if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_contain_)(${targetCharsRegexAtLeastOne})(_end_in_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
                    $firstPart = $matches[1];
                    $secondPart = $matches[4];
                    $searchRegex = $firstPart . $targetCharsRegexAtLeastOne . $secondPart . $targetCharsRegexAtLeastOne;
                    $records = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($searchRegex), null, null, false, "RAND()");

                    $recordsSorted = [];
                    $regexList = ["/^${firstPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexZeroToNum}${endIn}$/", "/^${firstPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexAtLeastOne}$/", "/^${firstPart}${targetCharsRegexAtLeastOne}${secondPart}${targetCharsRegexZeroToNum}${endIn}$/"];

                    $added = 0;
                    foreach ($records as $record) {
                        if ($added < $limit) {
                            foreach ($regexList as $regex) {
                                if (preg_match($regex, $record->search)) {
                                    $recordsSorted[] = $record;
                                    ++$added;
                                    break;
                                }
                            }
                        }
                    }
                    if ($added < $limit) {
                        $recordsRemained = array_diff($records, $recordsSorted);
                        $recordsSorted = array_merge($recordsSorted, array_slice($recordsRemained, 0, $limit - $added));
                    }

                    if ($recordsSorted) {
                        return $recordsSorted;
                    } else {
                        return array_slice($recordsSorted, 0, $limit);
                    }
                }
            }
        } elseif ($argsNum === 3) {
            if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_start_with_)(${targetCharsRegexAtLeastOne})(_contain_)(${targetCharsRegexAtLeastOne})(_end_in_)${targetCharsRegexAtLeastOne}$/", $requestUri, $matches)) {
                $firstPart = $matches[1];
                $secondPart = $matches[4];
                $thirdPart = $matches[6];
                $searchRegex = $firstPart . $targetCharsRegexAtLeastOne . $secondPart . $targetCharsRegexAtLeastOne . $thirdPart . $targetCharsRegexAtLeastOne;
                $records = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($searchRegex), null, null, false, "RAND()");

                $recordsSorted = [];
                $regexList = ["/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}${thirdPart}${targetCharsRegexZeroToNum}${endIn}$/", "/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}${thirdPart}${targetCharsRegexAtLeastOne}$/", "/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexAtLeastOne}${thirdPart}${targetCharsRegexZeroToNum}${endIn}$/", "/^${firstPart}${targetCharsRegexAtLeastOne}${secondPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}${thirdPart}${targetCharsRegexZeroToNum}${endIn}$/", "/^${firstPart}${startWith}${targetCharsRegexZeroToNum}${secondPart}${targetCharsRegexAtLeastOne}${thirdPart}${targetCharsRegexAtLeastOne}$/", "/^${firstPart}${targetCharsRegexAtLeastOne}${secondPart}${targetCharsRegexZeroToNum}${contain}${targetCharsRegexZeroToNum}${thirdPart}${targetCharsRegexAtLeastOne}$/", "/^${firstPart}${targetCharsRegexAtLeastOne}${secondPart}${targetCharsRegexAtLeastOne}${thirdPart}${targetCharsRegexZeroToNum}${endIn}$/"];

                $added = 0;
                foreach ($records as $record) {
                    if ($added < $limit) {
                        foreach ($regexList as $regex) {
                            if (preg_match($regex, $record->search)) {
                                $recordsSorted[] = $record;
                                ++$added;
                                break;
                            }
                        }
                    }
                }
                if ($added < $limit) {
                    $recordsRemained = array_diff($records, $recordsSorted);
                    $recordsSorted = array_merge($recordsSorted, array_slice($recordsRemained, 0, $limit - $added));
                }

                if ($recordsSorted) {
                    return $recordsSorted;
                } else {
                    return array_slice($recordsSorted, 0, $limit);
                }
            }
        }
    }
    else {
        if (str_starts_with($requestUri, "unscramble_")) {
            return getRecordsUseRegex($tableName, $columnName, "^unscramble_", null, $limit, false, "RAND()");
        } elseif (str_starts_with($requestUri, "find_words_with_missing_letters_")) {
            return getRecordsUseRegex($tableName, $columnName, "^find_words_with_missing_letters_", null, $limit, false, "RAND()");
        }
    }
}


function formatTitle(string $requestUri) { 
    $targetCharsRegexAtLeastOne = "[a-z\-']+";
    $targetCharsAllowWildcardsRegexAtLeastOne = "[a-z\-'*~]+";

    if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_(start_with|contain|end_in)_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
        return ucwords(str_replace("_", " ", $matches[1])) . strtoupper($matches[4]);
    }

    if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_start_with_)(${targetCharsRegexAtLeastOne})(_contain_|_end_in_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
        return ucwords(str_replace("_", " ", $matches[1])) . strtoupper($matches[3]) . " And" . ucwords(str_replace("_", " ", $matches[4])) . strtoupper($matches[5]);
    }

    if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_contain_)(${targetCharsRegexAtLeastOne})(_end_in_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
        return ucwords(str_replace("_", " ", $matches[1])) . strtoupper($matches[3]) . " And" . ucwords(str_replace("_", " ", $matches[4])) . strtoupper($matches[5]);
    }

    if (preg_match("/^((tagalog|cebuano|ilocano|hiligaynon)_words_that_start_with_)(${targetCharsRegexAtLeastOne})(_contain_)(${targetCharsRegexAtLeastOne})(_end_in_)(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
        return ucwords(str_replace("_", " ", $matches[1])) . strtoupper($matches[3]) . "," . ucwords(str_replace("_", " ", $matches[4])) . strtoupper($matches[5]) . ", And" . ucwords(str_replace("_", " ", $matches[6])) . strtoupper($matches[7]);
    }

    if (preg_match("/^(unscramble)_(${targetCharsRegexAtLeastOne})$/", $requestUri, $matches)) {
        return ucfirst($matches[1]) . " " . strtoupper($matches[2]);
    }

    if (preg_match("/^(find_words_with_missing_letters_)(${targetCharsAllowWildcardsRegexAtLeastOne})$/", $requestUri, $matches)) {
        return ucwords(str_replace("_", " ", $matches[1])) . strtoupper($matches[2]);
    }
}
