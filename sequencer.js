// 生活音シーケンサー（Web Audio API）
// 16ステップをBPMに合わせて進め、ONのマスでそのトラックの音を鳴らす
(function () {
  var sounds = window.SOUNDS || [];
  var grid = document.getElementById('grid');
  if (!grid || sounds.length === 0) return;

  var STEPS = 16;
  // steps[トラック番号][ステップ番号] = true/false
  var steps = sounds.map(function () {
    return Array(STEPS).fill(false);
  });

  // 保存済みパターンがあれば復元する（音IDで対応付け）
  if (window.SAVED_PATTERN && window.SAVED_PATTERN.tracks) {
    window.SAVED_PATTERN.tracks.forEach(function (track) {
      var i = sounds.findIndex(function (s) { return s.id === track.sound_id; });
      if (i >= 0 && Array.isArray(track.steps)) {
        for (var j = 0; j < STEPS; j++) steps[i][j] = !!track.steps[j];
      }
    });
  }

  // グリッドを描画する
  sounds.forEach(function (sound, trackIndex) {
    var row = document.createElement('div');
    row.className = 'track';
    var label = document.createElement('div');
    label.className = 'track-label';
    label.textContent = sound.title;
    row.appendChild(label);
    for (var step = 0; step < STEPS; step++) {
      (function (step) {
        var cell = document.createElement('button');
        cell.type = 'button';
        cell.className = 'cell' + (step % 4 === 0 ? ' beat' : '');
        cell.dataset.track = trackIndex;
        cell.dataset.step = step;
        if (steps[trackIndex][step]) cell.classList.add('on');
        cell.addEventListener('click', function () {
          steps[trackIndex][step] = !steps[trackIndex][step];
          cell.classList.toggle('on', steps[trackIndex][step]);
        });
        row.appendChild(cell);
      })(step);
    }
    grid.appendChild(row);
  });

  // 音声ファイルを読み込んでAudioBufferにする
  var audioCtx = null;
  var buffers = sounds.map(function () { return null; });
  async function loadBuffers() {
    if (!audioCtx) audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    await Promise.all(sounds.map(async function (sound, i) {
      if (buffers[i]) return;
      var res = await fetch(sound.file_path);
      var arrayBuffer = await res.arrayBuffer();
      buffers[i] = await audioCtx.decodeAudioData(arrayBuffer);
    }));
  }

  function playSound(trackIndex) {
    if (!buffers[trackIndex]) return;
    var source = audioCtx.createBufferSource();
    source.buffer = buffers[trackIndex];
    source.connect(audioCtx.destination);
    source.start();
  }

  // 再生ループ（16分音符ごとに1ステップ進める）
  var timer = null;
  var currentStep = 0;
  function highlight(step) {
    document.querySelectorAll('.cell').forEach(function (cell) {
      cell.classList.toggle('playing', Number(cell.dataset.step) === step);
    });
  }
  async function start() {
    await loadBuffers();
    await audioCtx.resume();
    stop();
    currentStep = 0;
    var tick = function () {
      highlight(currentStep);
      sounds.forEach(function (_, trackIndex) {
        if (steps[trackIndex][currentStep]) playSound(trackIndex);
      });
      currentStep = (currentStep + 1) % STEPS;
      var bpm = Math.min(240, Math.max(40, Number(document.getElementById('bpm').value) || 100));
      timer = setTimeout(tick, (60 / bpm / 4) * 1000);
    };
    tick();
  }
  function stop() {
    if (timer) clearTimeout(timer);
    timer = null;
    highlight(-1);
  }

  document.getElementById('play').addEventListener('click', start);
  document.getElementById('stop').addEventListener('click', stop);
  document.getElementById('clear').addEventListener('click', function () {
    steps = sounds.map(function () { return Array(STEPS).fill(false); });
    document.querySelectorAll('.cell.on').forEach(function (c) { c.classList.remove('on'); });
  });

  // パターン保存（JSONでAPIへ送る）
  document.getElementById('save-form').addEventListener('submit', async function (e) {
    e.preventDefault();
    var payload = {
      title: document.getElementById('pattern-title').value,
      bpm: Number(document.getElementById('bpm').value) || 100,
      data: {
        tracks: sounds.map(function (sound, i) {
          return { sound_id: sound.id, steps: steps[i] };
        })
      }
    };
    var res = await fetch('api/pattern.php', {
      method: 'POST',
      headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': window.CSRF_TOKEN },
      body: JSON.stringify(payload)
    });
    var message = document.getElementById('save-message');
    message.textContent = res.ok ? '保存しました' : '保存に失敗しました';
  });
})();
