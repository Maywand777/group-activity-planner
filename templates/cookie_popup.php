          
          <?php
          if (!isset($_COOKIE['cookies'])) {
          echo '<div id="myPopup" class="popup">';
          echo '  <div class="popup-content">';
          echo '    <h1>';
          echo '      Cookies van IWNB';
          echo '    </h1>';
          echo '    <p>Wij gebruiken cookies om informatie op te slaan en in te zien op het aparaat dat je gebruikt</p>';
          echo '    <p>Wij gebruiken deze informatie om de website te verbeteren en om jouw ervaring te verbeteren</p>';
          echo '    <div><a href="pages/privacy.html" target="_blank" rel="noreferrer noopener">Klik hier om onze privacy policy te lezen</a></div>';
          echo '    <div class="button-container">';
          echo '      <button class="knop2" id="closePopupNo">';
          echo '        Reject';
          echo '      </button>';
          echo '      <button class="knop1" id="closePopupYes">';
          echo '        Accept';
          echo '      </button>';
          echo '    </div>';
          echo '  </div>';
          echo '</div>';
          }
          ?>