<?php 
require_once "model/search_stats_db.php";
require_once "model/db_functions.php";
require_once "config-variables.php";
$totalVisits = SearchStatsDB::getTotalVisits();
include 'header.php';
?>

<!-- <div class="sf"> -->
<div class="all-tools">
    <div class="tools-container">
        <div class="tool-container search-by-parts">
            <header class="tool-header">
                <h1><span class="tool-title"><?php echo $searchToolTitle; ?></span></h1>
            </header>
            <div class="form-wrapper">
                <form action="search.php" method="get">
                    <input type="submit" value="Find">
                    <select name="language" title="Support for other Philippine languages will be added in the future.">
                        <option value="tagalog">Tagalog</option>
                        <!--<option value="cebuano">Cebuano</option>-->
                        <!--<option value="ilocano">Ilocano</option>-->
                        <!--<option value="hiligaynon">Hiligaynon</option>-->
                    </select>
                    Words That
                    <div class="parts-inputs">
                        <div class="text-field">
                            <input type="text" maxlength="60" name="start_with" id="start_with">
                            <label for="start_with">Start With</label><span>Start With</span>
                        </div>
                        <div class="text-field">
                            <input type="text" maxlength="60" name="contain" id="contain">
                            <label for="contain">Contain</label><span>Contain</span>
                        </div>
                        <div class="text-field">
                            <input type="text" maxlength="60" name="end_in" id="end_in">
                            <label for="end_in">End In</label><span>End In</span>
                        </div>
                    </div>
                    <input type="hidden" name="redirect" value="redirect">
                </form>
            </div>
        </div>

        <div class="tool-container unscrambler">
            <header class="tool-header">
                <h1><span class="tool-title"><?php echo $unscrambleToolTitle; ?></span></h1>
                <h2><?php echo $unscrambleToolSubtitle; ?></h2>
            </header>
            <div class="form-wrapper">
                <form action="unscramble.php" method="get">
                    <input type="submit" value="Unscramble">
                    <input type="text" name="query" placeholder="Enter Letters">
                    <input type="hidden" name="redirect" value="redirect">
                </form>
            </div>
        </div>

        <div class="tool-container crossword-solver">
            <header class="tool-header">
                <h1><span class="tool-title"><?php echo $crosswordToolTitle; ?></span></h1>
                <h2><?php echo $crosswordToolSubtitle; ?></h2>
            </header>
            <div class="form-wrapper">
                <form action="crossword.php" method="get">
                    <input type="submit" value="Find Words">
                    <input type="text" name="query" placeholder="Enter Pattern"><br>
                    <input type="hidden" name="redirect" value="redirect">
                </form>
                <small><?php echo $crosswordSolverInstruction; ?></small>
            </div>
        </div>
    </div>
</div>

<?php

$popularSearches = getPopularSearches(15);
if ($popularSearches) {
    echo "<aside class=\"popular-searches\" id=\"ps\"><div class=\"popular-searches-container\"><h3>Popular Searches</h3><ul class=\"search-list\">";
    foreach ($popularSearches as $popularSearch) {
        $search = $popularSearch->search;
        $linkTitle = formatTitle($search);
        echo "<li><a href=\"${search}\">${linkTitle}</a></li>";
    }
    echo "</ul></div></aside>";
}
    
include 'footer.php';
