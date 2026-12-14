<?php /* Illustrated area map, not to scale. Original artwork. */ ?>
<figure class="area-map">
<svg viewBox="0 0 1000 560" role="img" aria-labelledby="map-title map-desc">
  <title id="map-title">Map of the area around Ranthambore Nature Camp</title>
  <desc id="map-desc">The camp is on Ranthambhore Road, about 2 km before the main gate of Ranthambore National Park. Sawai Madhopur station is about 10 km west. Ranthambore Fort and Padam Talao lake are inside the park. Jaipur is about 180 km north, and the Chambal river lies to the south.</desc>
  <defs>
    <pattern id="trees" width="26" height="26" patternUnits="userSpaceOnUse"><circle cx="6" cy="6" r="3.2" fill="#2c6a55" opacity=".35"/><circle cx="19" cy="17" r="2.6" fill="#2c6a55" opacity=".3"/></pattern>
  </defs>
  <rect width="1000" height="560" fill="#efe7d6"/>
  <!-- reserve -->
  <path d="M640 70c90-30 210-20 290 40 60 46 70 150 40 230-30 82-110 160-210 170-90 9-150-40-160-110-8-56 30-90 20-140C610 200 560 100 640 70z" fill="#cfdcc4"/>
  <path d="M640 70c90-30 210-20 290 40 60 46 70 150 40 230-30 82-110 160-210 170-90 9-150-40-160-110-8-56 30-90 20-140C610 200 560 100 640 70z" fill="url(#trees)"/>
  <text x="820" y="118" class="m-area">Ranthambore</text>
  <text x="820" y="146" class="m-area">Tiger Reserve</text>
  <!-- hills, fort and lake -->
  <path d="M800 226l30-40 26 30 22-24 30 34z" fill="#b7c7a9"/>
  <path d="M830 190h44v-10h8v10h8v-14h8v14h8v22h-76z" fill="#8a6a3b"/>
  <text x="862" y="250" class="m-label" text-anchor="middle">Ranthambore Fort</text>
  <ellipse cx="860" cy="320" rx="46" ry="16" fill="#9fc4cf"/>
  <text x="860" y="354" class="m-small" text-anchor="middle">Padam Talao lake</text>
  <!-- chambal -->
  <path d="M520 560c60-40 120-30 190-56s140-10 210-40 80-20 80-20" fill="none" stroke="#9fc4cf" stroke-width="12" stroke-linecap="round"/>
  <text x="760" y="536" class="m-small">Chambal river, to the south</text>
  <!-- surwal lake -->
  <ellipse cx="470" cy="190" rx="38" ry="14" fill="#9fc4cf"/>
  <text x="470" y="170" class="m-small" text-anchor="middle">Surwal Lake</text>
  <!-- road -->
  <path id="road" d="M110 360C230 350 300 320 400 316s170 6 230-6 60-14 70-14" fill="none" stroke="#a8844f" stroke-width="4" stroke-dasharray="10 9" stroke-linecap="round"/>
  <text class="m-small" dy="-10"><textPath href="#road" startOffset="34%">Ranthambhore Road</textPath></text>
  <!-- gate -->
  <rect x="694" y="284" width="18" height="18" transform="rotate(45 703 293)" fill="#1e4a3c"/>
  <text x="722" y="322" class="m-label">Main gate</text>
  <!-- camp -->
  <g class="m-camp">
    <circle cx="590" cy="312" r="26" fill="#e08a2e" opacity=".22"/>
    <circle cx="590" cy="312" r="11" fill="#e08a2e"/>
    <text x="540" y="360" class="m-camp-label" text-anchor="middle">Ranthambore Nature Camp</text>
    <text x="540" y="382" class="m-small" text-anchor="middle">Khilchipur, near Sherpur Helipad</text>
  </g>
  <!-- distance label -->
  <path d="M604 296c30-20 60-20 86-6" fill="none" stroke="#1e4a3c" stroke-width="1.5" marker-end=""/>
  <text x="640" y="276" class="m-dist" text-anchor="middle">2 km</text>
  <!-- town and station -->
  <circle cx="110" cy="360" r="9" fill="#1e4a3c"/>
  <text x="110" y="392" class="m-label" text-anchor="middle">Sawai Madhopur</text>
  <text x="110" y="414" class="m-small" text-anchor="middle">Railway station, about 10 km</text>
  <!-- jaipur arrow -->
  <path d="M150 300C170 220 180 160 200 90" fill="none" stroke="#1e4a3c" stroke-width="2" stroke-dasharray="4 6"/>
  <path d="M192 96l9-18 6 20z" fill="#1e4a3c"/>
  <text x="214" y="80" class="m-label">Jaipur, about 180 km</text>
  <text x="214" y="102" class="m-small">Nearest airport</text>
  <!-- compass -->
  <g transform="translate(70 90)"><circle r="26" fill="none" stroke="#a8844f"/><path d="M0-20l6 20h-12z" fill="#1e4a3c"/><text y="-30" class="m-small" text-anchor="middle">N</text></g>
</svg>
<figcaption>Illustration, not to scale. <a class="text-link" href="https://www.google.com/maps/dir/?api=1&amp;destination=<?= rawurlencode(MAP_QUERY) ?>" target="_blank" rel="noopener">Directions in Google Maps</a></figcaption>
</figure>
