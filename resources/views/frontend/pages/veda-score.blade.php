@extends('frontend.layouts.app')

@section('title', 'Veda Score™ - CIBIL Score of Your House | Veda Vastu Design')

@section('content')
<link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,500;0,600;1,500&family=Manrope:wght@400;600;700;800&display=swap" rel="stylesheet">
<style>
  .veda-score-page{background:#FFF8F0;color:#222;padding:24px 0 48px;font-family:'Segoe UI',Arial,sans-serif;font-size:16px;line-height:1.5;font-weight:400}
  .veda-score-page *{box-sizing:border-box}
  .veda-score-page h1,.veda-score-page h2,.veda-score-page h3,.veda-score-page h4{font-family:'Segoe UI',Arial,sans-serif;font-weight:700;line-height:1.3;color:#222;padding:0;text-transform:none;letter-spacing:normal}
  .veda-score-page h2{font-size:24px;margin:16px 0}
  .veda-score-page h4{font-size:16px;margin:0 0 10px;color:#222}
  .veda-score-page p{margin:12px 0;padding:0;font-size:16px;line-height:1.5}
  .veda-score-page ul,.veda-score-page ol{margin:10px 0;padding-left:20px;list-style-position:outside}
  .veda-score-page ul{list-style-type:disc}
  .veda-score-page ol{list-style-type:decimal}
  .veda-score-page li{margin:4px 0;line-height:1.45}
  .veda-score-page .wrap{width:100%;max-width:900px;margin:0 auto;padding:20px}
  .veda-score-page .vs-header{text-align:center;padding:20px 0 10px}
  .veda-score-page .vs-header h1{font-size:32px;margin:8px 0 6px;color:#7A2E0E}
  .veda-score-page .vs-header p{color:#666;font-size:16px;margin:4px 0}
  .veda-score-page .badge{background:#7A2E0E;color:#fff;padding:6px 14px;border-radius:20px;font-size:13px;font-weight:400;line-height:1.4;display:inline-block;position:static;top:auto;white-space:normal}
  .veda-score-page .card{display:block;position:static;overflow:visible;transition:none;background:#fff;border:1px solid #eee;border-radius:16px;padding:20px;margin:16px 0;box-shadow:0 4px 20px rgba(0,0,0,.05)}
  .veda-score-page .card:hover{transform:none;box-shadow:0 4px 20px rgba(0,0,0,.05)}
  .veda-score-page .card h3{margin:0 0 12px;padding:0;font-size:18px;color:#7A2E0E}
  .veda-score-page .card p{padding:0;font-size:16px}
  .veda-score-page label{font-size:14px;font-weight:600;display:block;margin:12px 0 6px;color:#222}
  .veda-score-page select,.veda-score-page input{width:100%;padding:12px;border:1px solid #ddd;border-radius:10px;font-family:inherit;font-size:15px;line-height:1.4;color:#222;background:#FFFBF7}
  .veda-score-page .grid{display:grid;grid-template-columns:1fr 1fr;gap:12px}
  @media(max-width:600px){.veda-score-page .grid{grid-template-columns:1fr}}
  .veda-score-page .btn{display:block;width:100%;min-height:0;padding:16px;background:#FF6B00;color:#fff;border:none;border-radius:12px;font-family:inherit;font-size:18px;font-weight:700;line-height:1.3;text-align:center;cursor:pointer;margin-top:16px;transition:none}
  .veda-score-page .btn:hover{background:#e85d00;color:#fff;transform:none}
  .veda-score-page .btn:focus{outline:none;box-shadow:none}
  .veda-score-page .btn2{display:inline-block;padding:12px 18px;border-radius:10px;border:none;font-family:inherit;font-size:14px;font-weight:700;line-height:1.3;cursor:pointer;margin:6px}
  .veda-score-page #result{display:none}
  .veda-score-page .gauge{width:180px;height:180px;border-radius:50%;display:flex;align-items:center;justify-content:center;margin:16px auto;flex-direction:column;color:#fff;font-weight:800}
  .veda-score-page .gauge span:first-child{font-size:48px;line-height:1}
  .veda-score-page .pill{display:inline-block;padding:6px 12px;border-radius:20px;color:#fff;font-weight:700;margin-top:8px}
  .veda-score-page .two-col{display:grid;grid-template-columns:1fr 1fr;gap:16px}
  @media(max-width:600px){.veda-score-page .two-col{grid-template-columns:1fr}}
  .veda-score-page .good{background:#E8F5E9;padding:14px;border-radius:12px}
  .veda-score-page .bad{background:#FFEBEE;padding:14px;border-radius:12px}
  .veda-score-page .breakdown{font-size:14px}
  .veda-score-page .breakdown div{display:flex;justify-content:space-between;padding:8px 0;border-bottom:1px dashed #eee}
  .veda-score-page .cta{display:block;min-height:0;position:static;overflow:visible;background:#7A2E0E;color:#fff;padding:18px;border-radius:14px;text-align:center;margin-top:16px}
  .veda-score-page .cta h3{font-size:19px;color:#fff;margin:0;padding:0}
  .veda-score-page .cta p{max-width:none;margin:10px 0;padding:0;font-size:15px;color:#fff}
  .veda-score-page .cta a,.veda-score-page .cta a:hover,.veda-score-page .cta a:focus,.veda-score-page .cta a:visited{display:inline-block;background:#FFC107;color:#000;padding:12px 20px;border-radius:10px;text-decoration:none;font-weight:800;margin:8px 6px}
  .veda-score-page small{color:#888;font-size:12px;line-height:1.5;display:block;margin-top:12px;text-align:center}
  .veda-score-page .compass{background:#FFF3CD;border:1px solid #FFC107;border-radius:12px;padding:14px;margin:12px 0}
</style>

<div class="veda-score-page">
  <div class="wrap">
    <div class="vs-header">
      <span class="badge">VEDA VASTU DESIGN • FREE TOOL</span>
      <h1>Veda Score™</h1>
      <p>The CIBIL Score of Your House • 0 to 100 • Check in 2 Minutes</p>
      <p><b>80+ = Excellent &nbsp;|&nbsp; 65-79 = Good &nbsp;|&nbsp; 50-64 = Average &nbsp;|&nbsp; Below 50 = Risky</b></p>
    </div>

    <div class="card" id="formCard">
      <h3>1. Your Details</h3>
      <div class="grid">
        <div><label>Your Name</label><input id="name" placeholder="e.g. Rahul Sharma"></div>
        <div><label>WhatsApp Number</label><input id="phone" placeholder="98XXX XXXXX"></div>
      </div>
      <div class="grid">
        <div><label>Property Type</label><select id="propType"><option>Flat / Apartment</option><option>Independent House</option><option>Plot</option><option>Shop / Office</option></select></div>
        <div><label>City</label><input id="city" placeholder="e.g. Raipur"></div>
      </div>

      <h3>2. Vastu Details</h3>
      <!-- COMPASS HELP BOX - IMPORTANT -->
      <div class="compass">
        <b>🧭 Don't know your directions? Do this in 30 seconds:</b>
        <ol style="font-size:14px;line-height:1.6;margin:8px 0 0 18px;padding:0">
          <li>Stand in the <b>middle of your house</b> (Brahmasthan)</li>
          <li>Open <b>Compass App</b> in your mobile - iPhone: Compass App, Android: Google Maps Compass or download "Compass" app</li>
          <li>Hold phone <b>flat in your hand</b>, let needle settle</li>
          <li>Face your <b>Main Door and look out</b> - the direction shown = Your House Facing</li>
          <li>Same way, stand in middle and check where Kitchen / Bedroom / Toilet is</li>
        </ol>
        <p style="font-size:13px;margin:8px 0 0">Tip: Don't stand near fridge / metal / magnet - it disturbs compass. Step 1 foot away.</p>
      </div>

      <label>Main Entrance Direction / Pada</label>
      <select id="entrance">
        <option value="20">East - E3 / E4 (Best)</option>
        <option value="20">West - W3 / W4 (Best)</option>
        <option value="20">North - N3 / N4 (Best)</option>
        <option value="20">South - S3 / S4 (Best)</option>
        <option value="12">E1 / E2 / W1 / W2 / N1 / N2 / S1 / S2</option>
        <option value="8">E5 / W5 / N5 / S5</option>
        <option value="0">South-West / E6-E8 / W6-W8 / N6-N8 / S6-S8</option>
        <option value="20">Don't Know - North-East Entrance (Assume Good)</option>
      </select>

      <label>Kitchen Direction</label>
      <select id="kitchen">
        <option value="15">South-East (Agni) - Perfect</option>
        <option value="10">North-West - Good</option>
        <option value="8">South - Average</option>
        <option value="5">West / North - Weak</option>
        <option value="0">North-East / South-West - High Dosha</option>
      </select>

      <label>Master Bedroom Direction</label>
      <select id="bedroom">
        <option value="15">South-West - Perfect Owner Zone</option>
        <option value="10">South - Good</option>
        <option value="8">West - Average</option>
        <option value="5">North-West - Unstable</option>
        <option value="0">North-East / South-East - High Dosha</option>
      </select>

      <label>Toilet / Septic Tank Direction</label>
      <select id="toilet">
        <option value="10">North-West - Perfect</option>
        <option value="8">West - Good</option>
        <option value="5">South / South-East - Average</option>
        <option value="2">North / East - Weak</option>
        <option value="0">North-East / South-West / Center - Severe Dosha</option>
      </select>

      <label>Plot / Flat Shape</label>
      <select id="shape">
        <option value="5">Square / Rectangle 1:1.5 - Perfect</option>
        <option value="3">Rectangle 1:2 - Average</option>
        <option value="0">Irregular / L-Shape / Triangular</option>
      </select>

      <label>Slope / Balcony</label>
      <select id="slope">
        <option value="5">High in SW, Low in NE / Balcony in NE-North</option>
        <option value="3">Level Plot</option>
        <option value="0">High in NE, Low in SW / Balcony in SW</option>
      </select>

      <label>Brahmasthan - Center of House</label>
      <select id="center">
        <option value="10">Open, Light, No Heavy - Perfect</option>
        <option value="8">Living / Dining, Light Weight</option>
        <option value="3">Heavy Furniture / Staircase</option>
        <option value="0">Toilet / Kitchen / Septic in Center</option>
      </select>

      <h3>3. Astro Compatibility</h3>
      <label>Your Rashi / Moon Sign</label>
      <select id="rashi">
        <option value="fire">Mesha / Simha / Dhanu (Fire)</option>
        <option value="earth">Vrishabha / Kanya / Makara (Earth)</option>
        <option value="air">Mithuna / Tula / Kumbha (Air)</option>
        <option value="water">Karka / Vrischika / Meena (Water)</option>
        <option value="unknown">Don't Know</option>
      </select>

      <label>House Facing (For Astro Match)</label>
      <select id="facing">
        <option value="East">East</option><option value="South">South</option><option value="West">West</option><option value="North">North</option><option value="North-East">North-East</option><option value="South-West">South-West</option>
      </select>

      <label>Did you do Griha Pravesh with Muhurat?</label>
      <select id="muhurat"><option value="5">Yes, with Muhurat</option><option value="2">No / Don't Remember</option><option value="0">Bought on Amavasya / Rahu Kalam</option></select>

      <label>Any major financial / health stress in last 2 years?</label>
      <select id="stress"><option value="5">No - All Stable</option><option value="2">Yes - Some Stress</option></select>

      <button class="btn" onclick="calculateScore()">Check My Veda Score FREE →</button>
      <small>Free instant score. Your full 12-page report is available after score.</small>
    </div>

    <!-- RESULT -->
    <div class="card" id="result">
      <div style="text-align:center">
        <h2>Your Veda Score</h2>
        <div class="gauge" id="gauge"><span id="scoreNum">0</span><span>/ 100</span></div>
        <div class="pill" id="gradePill">Excellent</div>
        <p id="gradeDesc"></p>
      </div>

      <div class="two-col">
        <div class="good"><h4>✅ Your Strengths</h4><ul id="strengths"></ul></div>
        <div class="bad"><h4>⚠️ Needs Attention</h4><ul id="weaknesses"></ul></div>
      </div>

      <h3 style="margin-top:20px">Score Breakdown (Like CIBIL)</h3>
      <div class="breakdown" id="breakdown"></div>

      <!-- SHAREABLE RESULT CARD -->
      <h3 style="margin-top:24px;text-align:center">Your Shareable Result Card</h3>
      <div id="vedaCard" style="background:#FFF8F0;border:2px solid #7A2E0E;border-radius:16px;padding:20px;text-align:center;max-width:420px;margin:0 auto;">
        <h2 style="color:#7A2E0E;margin:0">VEDA SCORE™</h2>
        <p style="margin:4px 0;color:#666">Veda Vastu Design</p>
        <div style="width:150px;height:150px;border-radius:50%;background:#2E7D32;color:#fff;display:flex;flex-direction:column;align-items:center;justify-content:center;margin:16px auto;" id="cardCircle">
          <span id="cardScore" style="font-size:48px;font-weight:800">82</span><span>/ 100</span>
        </div>
        <div id="cardGrade" style="background:#2E7D32;color:#fff;padding:8px 16px;border-radius:20px;display:inline-block;font-weight:700">EXCELLENT - Veda Certified</div>
        <div style="display:flex;gap:10px;margin:16px 0">
          <div style="flex:1;background:#fff;border:1px solid #ddd;border-radius:10px;padding:10px">Entrance<br><b id="cardEntrance">20/20</b></div>
          <div style="flex:1;background:#fff;border:1px solid #ddd;border-radius:10px;padding:10px">Kitchen<br><b id="cardKitchen">15/15</b></div>
          <div style="flex:1;background:#fff;border:1px solid #ddd;border-radius:10px;padding:10px">Astro<br><b id="cardAstro">18/20</b></div>
        </div>
        <p style="background:#7A2E0E;color:#FFC107;padding:10px;border-radius:10px;font-weight:700;margin:0">Check your house score free at<br>vedavastudesign.com</p>
      </div>

      <div style="text-align:center;margin-top:12px">
        <button class="btn2" style="background:#7A2E0E;color:#fff" onclick="downloadCard()">⬇ Download Card as Image</button>
        <button class="btn2" style="background:#25D366;color:#fff" onclick="shareCard()">Share on WhatsApp</button>
      </div>

      <div class="cta">
        <h3 style="margin:0">Get Your Full 12-Page Veda Report - ₹999</h3>
        <p>Complete remedies, Astro analysis, 3D correction plan, No demolition solutions.</p>
        <a href="https://wa.me/918926135500" target="_blank" id="waLink">Get Full Report on WhatsApp →</a>
        <a href="{{ route('appointment') }}">Book 1:1 Consultation</a>
      </div>
      <small>Veda Score™ is indicative guidance based on classical Vastu Shastra and Vedic Astrology. It is not financial or legal advice. For plot purchase, please consult full report. © Veda Vastu Design - vedavastudesign.com</small>
      <button class="btn" onclick="location.reload()" style="background:#eee;color:#333">Check Another House</button>
    </div>
  </div>
</div>

<script src="https://cdnjs.cloudflare.com/ajax/libs/html2canvas/1.4.1/html2canvas.min.js"></script>
<script>
function calculateScore(){
  const get = id => document.getElementById(id).value;
  const getNum = id => parseInt(document.getElementById(id).value) || 0;
  let entrance = getNum('entrance'), kitchen = getNum('kitchen'), bedroom = getNum('bedroom'), toilet = getNum('toilet'), shape = getNum('shape'), slope = getNum('slope'), center = getNum('center'), muhurat = getNum('muhurat'), stress = getNum('stress');
  let rashi = get('rashi'), facing = get('facing'), astroMatch = 3;
  if(rashi==='fire' && (facing==='East'||facing==='South')) astroMatch=10;
  else if(rashi==='earth' && (facing==='South'||facing==='West'||facing==='South-West')) astroMatch=10;
  else if(rashi==='air' && (facing==='West'||facing==='North')) astroMatch=10;
  else if(rashi==='water' && (facing==='North'||facing==='North-East'||facing==='East')) astroMatch=10;
  else if(rashi==='unknown') astroMatch=5;
  else astroMatch=3;
  let plot = shape+slope, astro = astroMatch+muhurat+stress;
  if(astro>20) astro=20;
  let total = entrance+kitchen+bedroom+toilet+plot+center+astro;
  if(total>100) total=100; if(total<0) total=0;
  let grade,color,desc;
  if(total>=80){grade='EXCELLENT • Veda Certified';color='#2E7D32';desc='This house supports you. Keep it as is, minor enhancement only.';}
  else if(total>=65){grade='GOOD';color='#66BB6A';desc='Good house. Minor remedies will make it Excellent.';}
  else if(total>=50){grade='AVERAGE';color='#FF9800';desc='Average. Correction needed before buying / living long-term.';}
  else if(total>=35){grade='POOR';color='#EF5350';desc='Poor. Do not buy without full consultation and remedies.';}
  else{grade='CRITICAL DOSHA';color='#B71C1C';desc='Critical Dosha. Full Astro-Vastu Audit Required urgently.';}
  document.getElementById('formCard').style.display='none';
  document.getElementById('result').style.display='block';
  document.getElementById('scoreNum').innerText=total;
  document.getElementById('gauge').style.background=color;
  document.getElementById('gradePill').innerText=grade;
  document.getElementById('gradePill').style.background=color;
  document.getElementById('gradeDesc').innerText=desc;
  let items=[{name:'Main Entrance',pts:entrance,max:20},{name:'Kitchen',pts:kitchen,max:15},{name:'Master Bedroom',pts:bedroom,max:15},{name:'Toilet / Septic',pts:toilet,max:10},{name:'Plot Shape + Slope',pts:plot,max:10},{name:'Brahmasthan (Center)',pts:center,max:10},{name:'Astro Compatibility',pts:astro,max:20}];
  items.sort((a,b)=>(b.pts/b.max)-(a.pts/a.max));
  document.getElementById('strengths').innerHTML=items.slice(0,3).map(i=>`<li>${i.name} - ${i.pts}/${i.max} - Strong</li>`).join('');
  document.getElementById('weaknesses').innerHTML=items.slice(-3).reverse().map(i=>`<li>${i.name} - ${i.pts}/${i.max} - Needs Correction</li>`).join('');
  document.getElementById('breakdown').innerHTML=items.map(i=>`<div><span>${i.name}</span><b>${i.pts} / ${i.max}</b></div>`).join('')+`<div style="font-weight:800"><span>Total Veda Score</span><b>${total} / 100</b></div>`;
  document.getElementById('cardScore').innerText=total;
  document.getElementById('cardGrade').innerText=grade;
  document.getElementById('cardGrade').style.background=color;
  document.getElementById('cardCircle').style.background=color;
  document.getElementById('cardEntrance').innerText=entrance+'/20';
  document.getElementById('cardKitchen').innerText=kitchen+'/15';
  document.getElementById('cardAstro').innerText=astro+'/20';
  let name=document.getElementById('name').value||'Friend';
  document.getElementById('waLink').href=`https://wa.me/918926135500?text=${encodeURIComponent('Hi Veda Vastu, I am '+name+'. My Veda Score is '+total+'/100 ('+grade+'). I want full report.')}`;
  const getText = id => {
    const el = document.getElementById(id);
    return el && el.options && el.selectedIndex >= 0 ? el.options[el.selectedIndex].text : '';
  };
  fetch('{{ route('veda.score.save') }}', {
    method: 'POST',
    headers: {
      'Content-Type': 'application/json',
      'Accept': 'application/json',
      'X-CSRF-TOKEN': '{{ csrf_token() }}'
    },
    body: JSON.stringify({
      name: document.getElementById('name').value.trim() || null,
      phone: document.getElementById('phone').value.trim() || null,
      property_type: get('propType') || null,
      city: document.getElementById('city').value.trim() || null,
      total_score: total,
      grade: grade,
      entrance_score: entrance,
      kitchen_score: kitchen,
      bedroom_score: bedroom,
      toilet_score: toilet,
      plot_score: plot,
      center_score: center,
      astro_score: astro,
      answers: {
        entrance: getText('entrance'),
        kitchen: getText('kitchen'),
        bedroom: getText('bedroom'),
        toilet: getText('toilet'),
        shape: getText('shape'),
        slope: getText('slope'),
        center: getText('center'),
        rashi: getText('rashi'),
        facing: getText('facing'),
        muhurat: getText('muhurat'),
        stress: getText('stress')
      }
    })
  }).catch(() => {});
  window.scrollTo({top:0,behavior:'smooth'});
}
function downloadCard(){
  html2canvas(document.getElementById('vedaCard')).then(canvas=>{
    let a=document.createElement('a'); a.download='My-Veda-Score.png'; a.href=canvas.toDataURL(); a.click();
  });
}
function shareCard(){
  let score=document.getElementById('cardScore').innerText;
  window.open('https://wa.me/?text='+encodeURIComponent('My house Veda Score is '+score+'/100! Check yours free at vedavastudesign.com - Veda Score, CIBIL Score of House'),'_blank');
}
</script>
@endsection
