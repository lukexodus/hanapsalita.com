<?php 
require_once "model/search_stats_db.php";
require_once "model/db_functions.php";
require_once "config-variables.php";
$totalVisits = SearchStatsDB::getTotalVisits();
include 'header.php';
?>

<div class="all-tools">
    <div class="ads"><?php echo $ads3; ?></div>
    <div class="tools-container">
        <div class="tool-container search-by-parts" id="search-by-parts">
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

        <div class="tool-container unscrambler" id="unscrambler">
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

        <div class="tool-container crossword-solver" id="crossword-solver">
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

<div class="article article-bordered main-content-container" lang="tl">
    <h1>HanapSalita.com</h1>
    <p>Ang <a href="/">HanapSalita</a> ay ang iyong pinakamakapangyarihang kasangkapan sa paghahanap ng mga salita. Sa pamamagitan ng website na ito ay magagamit mo ang tatlong kasangkapan para saliksikin ang wikang Filipino: <a href="/#search-by-parts">Search Words By Parts</a>, <a href="/#unscrambler">Anagram Solver/Unscrambler</a>, at <a href="/#crossword-solver">Crossword Solver</a>. Ang <a href="/">HanapSalita</a> ay pinapagana ng komprehensibo at patuloy na lumalaking mga database ng salita. Gamit ang website na ito, hindi kailanman naging mas madali at kombenyenteng maghanap ng mga salita sa iyong mga kamay.</p>

    <h2>Tagahanap ng Salita</h2>
    <p>Hilig mo bang matuto ng mga lenggwahe? Nasasabik ka bang makatuklas ng mga bagong salita para mapalaki ang iyong bokabularyo? Kung gayon ay mabuti! Ang libreng serbisyong ito ay tiyak na makakatulong sa iyo para malinang pa ang iyong kahusayan sa pagsasalita at pagsulat sa wikang Filipino. Ang website na ito ay gumagamit ng mga advanced na filters at ng malawak na koleksyon ng mga salita para mahanap mo ang mga nais mong matuklasang mga salita sa Filipino.</p>

    <h2>Katulong sa...</h2>
    <h3>Mga takdang-aralin</h3>
    <p>Madalas na tayong mga mag-aaral ay nagkakaroon ng mga gawain o mga takdang-aralin kung saan kailangan nating gumawa ng mga tula o ng mga Spoken Poetry sa Filipino. Isa ring aktibidad na madalas nating ginagawa ay ang pagbuo ng mga salita mula sa mga naibigay na nagulo-gulong grupo ng mga letra (jumbled/scrambled letters).</p>

    <p>Gamit ang website na ito ay hindi mo na kailangan pang paghirapang gawin ang mga aktibidad na ito. Ang kasangkapang <a href="/#search-by-parts">Search Words by Parts</a> ang maghahanap para sa iyo nga mga magkakatugmang salita o kahit ng mga salitang magkakapareho ng estraktura. Nandiyan rin ang <a href="/#unscrambler">Anagram Solver/Unscrambler</a> na bumubuo ng mga salita mula sa mga letrang iyong ibibigay.</p>

    <h3>Mga word games</h3>
    <p>Marahil ay mahilig ka ring maglaro ng Scrabble, Upwords, Wordscapes, Bananagrams, o ng mga parehong word games? Kung gayon ay makakakinabang ka rin sa website na ito dahil sa pamamagitan ng <a href="/#unscrambler">Anagram Solver/Unscrambler</a> ay mahahanap mo ang lahat ng mga salitang mabubuo mula sa mga grupo ng mga letra. Pagkatapos maglaro kasama ng iyong mga kaibigan ay maaari mong gamitin ang kasangkapang ito para matuklasan ang mga salitang hindi mo naisip buuin. Sa pamamagitan nito ay mapapabuti ang iyong kasanayan sa mga larong ito.</p>

    <p>Kung isa ka rin sa mga mahilig lumutas ng mga crossword puzzles ay makakatulong sa iyo ang <a href="/#crossword-solver">Crossword Solver</a>. Sa pamamagitan ng kasangkapang ito ay mahahanap mo ang mga salitang mabubuo mula sa mga grupo ng letrang may mga kulang-kulang o nawawalang titik. Gaya ng <a href="/#search-by-parts">Search Words By Parts</a>, ay magagamit mo rin ito para makahanap ng mga salitang magkakapareho ng estraktura ngunit gamit ang <a href="/#crossword-solver">Crossword Solver</a> ay makakabuo ka ng mga mas kumplikadong pattern sa paghahanap ng mga salita.</p>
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
