<div class="banner_ad"> </div>

    <footer class="main-footer">
        <div class="footer-container">
            <aside>
                <div id="copyright">
                &copy; 2022<?php echo date("Y") !== "2022" ? "-" . date("Y") : ""; ?> HanapSalita
                </div>
            </aside>
            <aside class="footer-nav">
                <ul>
                    <li><a href="/privacy">Privacy Policy</a></li>&nbsp;|&nbsp;<li><a href="/about#contact">Contact</a></li>
                </ul>
            </aside>
        </div>
    </footer>
</div>

<div class="popup-container" id="popup">
    <img id="close-button" class="close" src="/pics/close.svg">
    <div class="popup-title">
        <img src="/pics/sad-face.svg" class="popup-icon-img">
        <header class="popup-header"><div class="popup-icon">
        <h1>Adblock Detected...</h1></header>
    </div>
    <div class="popup-description">
        <p>Hi!<br>
Developing and maintaining a website like this takes a lot of time, effort, and resources. I would like this website to be freely accessible as long as it can, but currently my only source of funds come from advertisements. If this website has helped you, please consider whitelisting this site on your ad blocker. That would be greatly appreciated!</p><small>Please reload the site after whitelisting.</small>
    </div>
    <div class="button"><button id="i-understand-button" class="whitelist">I understand, I have disabled my ad blocker.</button></div>
</div>

<script src="/js/blockadblock.js"></script>

<script>
let popupInterval = 25000;
let initialPopup = false;
let adBlockerDetected = false;
let adBlockerDetectedManual = false;
let blockAdBlockUndefined = false;

var detector = function() {
let currentPopupInterval = initialPopup ? popupInterval : 2000;
setTimeout(function() {
	if(!document.getElementsByClassName) return;
	var ads =
	document.getElementsByClassName('banner_ad'),
	ad = ads[ads.length - 1];
        
	if(!ad || ad.innerHTML.length == 0 
	|| ad.clientHeight === 0) {
		console.log('Ad Blocker Detected (manual)');
                openPopup();
	} else {
		console.log('No Ad Blocker (manual)');
	}
}, currentPopupInterval);
}

const allContainer = document.getElementById('all-container');
const popup = document.getElementById('popup');
const closeButton = document.getElementById('close-button');
const iUnderstandButton = document.getElementById('i-understand-button');
function openPopup() {
allContainer.classList.toggle('blur');
popup.classList.toggle('open-popup');
initialPopup = true;
}
function closePopup() {
allContainer.classList.toggle('blur');
popup.classList.toggle('open-popup');
if (!blockAdBlockUndefined && adBlockerDetected) { setTimeout(blockAdBlock.check, popupInterval); }
else { detector(); }
}

closeButton.addEventListener('click', closePopup);
iUnderstandButton.addEventListener('click', closePopup);

function adBlockNotDetected() {
console.log('No Ad Blocker Detected');
adBlockerDetected = false;

}
function adBlockDetected() {
console.log('Ad Blocker Detected');
adBlockerDetected = true;
openPopup();
}

if(typeof blockAdBlock === 'undefined') {
console.log('blockAdBlock is undefined');
adBlockerDetected = true;
blockAdBlockUndefined = true;
adBlockDetected();
} else {
blockAdBlock.onDetected(adBlockDetected);
blockAdBlock.onNotDetected(adBlockNotDetected);
}

if (!adBlockerDetected && !initialPopup && window.addEventListener) {
    window.addEventListener('load', detector, false);
}
</script>

</body>
</html>
