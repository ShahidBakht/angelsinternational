<!doctype html>
<html lang="ps">
<head>
  <meta charset="utf-8" />
  <meta name="viewport" content="width=device-width,initial-scale=1" />
  <title>Pashto Typing Tool</title>
  <style>
    :root{--bg:#0f172a;--card:#0b1220;--accent:#06b6d4;--muted:#94a3b8;color-scheme:dark}
    body{font-family: system-ui,-apple-system,Segoe UI,Roboto,'Noto Naskh Arabic',sans-serif;margin:0;background:linear-gradient(180deg,#071020 0%, #0b1220 100%);color:#e6eef6;padding:20px}
    .container{max-width:980px;margin:0 auto}
    h1{font-size:1.6rem;margin:0 0 8px}
    p.lead{margin:0 0 18px;color:var(--muted)}
    .card{background:linear-gradient(180deg, rgba(255,255,255,0.02), rgba(255,255,255,0.01));padding:16px;border-radius:12px;box-shadow:0 6px 20px rgba(2,6,23,0.6);}
    textarea{width:100%;min-height:160px;padding:12px;border-radius:8px;border:1px solid rgba(255,255,255,0.04);background:transparent;color:inherit;font-size:20px;resize:vertical}
    .keyboard{display:grid;grid-template-columns:repeat(11,1fr);gap:6px;margin-top:12px}
    .key{background:rgba(255,255,255,0.03);padding:10px 8px;border-radius:8px;text-align:center;cursor:pointer;user-select:none;font-size:18px}
    .key.wide{grid-column:span 2}
    .controls{display:flex;gap:8px;margin-top:12px;flex-wrap:wrap}
    button.btn{background:linear-gradient(180deg,var(--accent),#0ea5a8);border:none;padding:8px 12px;border-radius:8px;color:#041016;cursor:pointer}
    button.ghost{background:transparent;border:1px solid rgba(255,255,255,0.06);color:var(--muted)}
    .small{font-size:0.9rem;padding:6px 10px}
    .row{display:flex;gap:8px;margin-top:12px}
    footer{margin-top:16px;color:var(--muted);font-size:0.9rem}
    @media (max-width:700px){.keyboard{grid-template-columns:repeat(6,1fr)} }
  </style>
</head>
<body>
  <div class="container">
    <h1>د پښتو ټایپنګ وسیله</h1>
    <p class="lead">دا ساده ویب پاڼه تاسو ته د پښتو حروفو د ښودلو او د متن د جوړولو آسانه لاره درکوي. تڼۍ باندې کلیک وکړئ ترڅو حرف داخل شي. تاسو کولی شئ متن کاپي، پاک، یا د فایل په توګه ښکته کړئ.</p>

    <div class="card">
      <label for="output">ستاسو متن:</label>
      <textarea id="output" placeholder="دلته پښتو ټایپ کړئ یا تڼۍ وکاروئ..."></textarea>

      <div class="controls">
        <button class="btn" id="copyBtn">کاپي کړئ</button>
        <button class="btn" id="downloadBtn">ډاونلوډ (txt)</button>
        <button class="ghost" id="clearBtn">پاکول</button>
        <button class="ghost" id="backspaceBtn">Backspace</button>
      </div>

      <div style="margin-top:14px;font-size:0.95rem;color:var(--muted)">حروف: (د کلیک له لارې داخل کړئ)</div>

      <div class="keyboard" id="keyboard"></div>

      <div class="row">
        <button class="ghost small" id="toggleNumbers">شمېرې/نښې بدلول</button>
        <button class="ghost small" id="largerFont">لوی فونټ</button>
        <button class="ghost small" id="normalFont">معمول فونټ</button>
      </div>

    </div>

    <footer>که غواړئ دا وېبپاڼه ستاسو لپاره بشپړه ډومېن/هوست کې چالان کړم، ماته ووایاست — زه کولی شم ZIP کښته فایل، لارښوونې د Hostinger/یا cPanel لپاره، او اضافي فیچرونه (ټرانسلیټر، آن-اسکرین کیبورډ انتخاب، فونټونه) برابر کړم.</footer>
  </div>

  <script>
    // Pashto letters arranged visually. You can edit or extend this list.
    const pashtoRows = [
      ['ا','ب','پ','ت','ټ','ث','ج','چ','ح','خ','د'],
      ['ډ','ر','ړ','ز','ژ','س','ش','ښ','ص','ض','ط'],
      ['ظ','ع','غ','ف','ق','ک','ګ','ل','م','ن','و'],
      ['ه','ۀ','ء','ي','ی','ې','ً','ٌ','ٍ','َ','ُ']
    ];

    const keyboard = document.getElementById('keyboard');
    const output = document.getElementById('output');

    function createKeys(rows){
      keyboard.innerHTML='';
      rows.forEach(row=>{
        row.forEach(ch=>{
          const btn = document.createElement('div');
          btn.className='key';
          btn.textContent=ch;
          btn.title = ch;
          btn.addEventListener('click',()=> insertChar(ch));
          keyboard.appendChild(btn);
        })
      });
      // add space key and enter
      const space = document.createElement('div');
      space.className='key wide';
      space.textContent='Space';
      space.addEventListener('click',()=> insertChar(' '));
      keyboard.appendChild(space);

      const enter = document.createElement('div');
      enter.className='key wide';
      enter.textContent='Enter';
      enter.addEventListener('click',()=> insertChar('\n'));
      keyboard.appendChild(enter);
    }

    function insertChar(ch){
      const start = output.selectionStart;
      const end = output.selectionEnd;
      const val = output.value;
      output.value = val.slice(0,start) + ch + val.slice(end);
      // move cursor after inserted char
      const newPos = start + ch.length;
      output.selectionStart = output.selectionEnd = newPos;
      output.focus();
    }

    createKeys(pashtoRows);

    // Controls
    document.getElementById('copyBtn').addEventListener('click', async ()=>{
      try{
        await navigator.clipboard.writeText(output.value);
        alert('متن کاپي شو.');
      }catch(e){
        // fallback
        output.select(); document.execCommand('copy'); alert('متن کاپي شو (فالبیک).');
      }
    });

    document.getElementById('clearBtn').addEventListener('click', ()=>{ if(confirm('آیا رښتیا غواړی متن پاک کړم؟')){ output.value=''; }});
    document.getElementById('backspaceBtn').addEventListener('click', ()=>{
      const s = output.selectionStart; const e = output.selectionEnd;
      if(s===e && s>0){ output.value = output.value.slice(0,s-1) + output.value.slice(e); output.selectionStart = output.selectionEnd = s-1; }
      else { output.value = output.value.slice(0,s) + output.value.slice(e); output.selectionStart = output.selectionEnd = s; }
      output.focus();
    });

    document.getElementById('downloadBtn').addEventListener('click', ()=>{
      const blob = new Blob([output.value],{type:'text/plain;charset=utf-8'});
      const a = document.createElement('a');
      a.href = URL.createObjectURL(blob); a.download = 'pashto-text.txt'; document.body.appendChild(a); a.click(); a.remove();
    });

    // Toggle to show numbers and punctuation
    const numberKeys = ['۰','۱','۲','۳','۴','۵','۶','۷','۸','۹','،','؟','؛','«','»','٪'];
    let showingNumbers = false;
    document.getElementById('toggleNumbers').addEventListener('click',()=>{
      showingNumbers = !showingNumbers;
      if(showingNumbers){
        createKeys([numberKeys]);
        document.getElementById('toggleNumbers').textContent='حروف ښکاره کړئ';
      }else{
        createKeys(pashtoRows);
        document.getElementById('toggleNumbers').textContent='شمېرې/نښې بدلول';
      }
    });

    document.getElementById('largerFont').addEventListener('click',()=>{ output.style.fontSize='26px'; });
    document.getElementById('normalFont').addEventListener('click',()=>{ output.style.fontSize='20px'; });

    // Allow typing with physical Pashto keyboard if user has it.
    // No transliteration implemented here.

  </script>
</body>
</html>
