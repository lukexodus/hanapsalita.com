<?php 
$phrasePure = "Word Lists | HanapSalita";
include "header.php";

require_once "model/db_functions.php";
require_once "util.php";
require_once "config-variables.php";
$targetCharsRegex = "[a-z\-']";
$targetCharsRegexAtLeastOne = "[a-z\-']+";
$targetCharsAllowWildcardsRegexAtLeastOne = "[a-z\-'~*]+";
$tableName = "search_stats";
$columnName = "search";

echo "<div class=\"article-container\"><div class=\"main-content-container word-lists\"><main>";
echo "<h1>Word Lists</h1>";
//echo "<div class=\"ads in-list\">$ads</div>";

foreach ($languagesSupported as $langNum=>$language) {
    $langCapitalized = ucfirst($language);
    $lists = ["${langCapitalized} Words That Start With"=>"${language}_words_that_start_with_${targetCharsRegex}", "${langCapitalized} Words That Contain"=>"${language}_words_that_contain_${targetCharsRegex}", "${langCapitalized} Words That End In"=>"${language}_words_that_end_in_${targetCharsRegex}", "${langCapitalized} Words That Start With And Contain"=>"${language}_words_that_start_with_${targetCharsRegexAtLeastOne}_contain_${targetCharsRegexAtLeastOne}", "${langCapitalized} Words That Start With And End In"=>"${language}_words_that_start_with_${targetCharsRegexAtLeastOne}_end_in_${targetCharsRegexAtLeastOne}", "${langCapitalized} Words That Contain And End In"=>"${language}_words_that_contain_${targetCharsRegexAtLeastOne}_end_in_${targetCharsRegexAtLeastOne}", "${langCapitalized} Words That Start With, Contain, And End In"=>"${language}_words_that_start_with_${targetCharsRegexAtLeastOne}_contain_${targetCharsRegexAtLeastOne}_end_in_${targetCharsRegexAtLeastOne}"];

    foreach ($lists as $title=>$regexQuery) {
        $records = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($regexQuery), null, null, false, null);
        echo "<section><h2>$title</h2><ul>";

        foreach ($records as $record) {
            $search = $record->search;
            $linkTitle = formatTitle($search);
            echo "<li><a href=\"${search}\">${linkTitle}</a></li>";
        }

        echo "</ul></section>";
    }

    //echo "<div class=\"ads in-list\">$ads</div>";

    $lists2 = ["Anagram Solver | Unscrambler"=>"unscramble_${targetCharsRegexAtLeastOne}", "Crossword Solver | Find Words With Missing Letters"=>"find_words_with_missing_letters_${targetCharsAllowWildcardsRegexAtLeastOne}"];

    foreach ($lists2 as $title=>$regexQuery) {
        $records = getRecordsUseRegex($tableName, $columnName, wrapWithCaretDollar($regexQuery), null, null, false, null);
        echo "<section><h2>$title</h2><ul>";

        foreach ($records as $record) {
            $search = $record->search;
            $linkTitle = formatTitle($search);
            echo "<li><a href=\"${search}\">${linkTitle}</a></li>";
        }

        echo "</ul></section>";
    }
}

echo "</main></div></div>";

include "footer.php";
