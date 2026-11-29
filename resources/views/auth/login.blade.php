
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | INNORA</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        body {
            min-height: 100vh;
            background: #1c171b;
            display: flex;
            justify-content: center;
            align-items: center;
            padding: 25px;
            color: #f5edf0;
            position: relative;
        }

        .grainient-bg {
            position: fixed;
            inset: 0;
            width: 100%;
            height: 100%;
            z-index: 0;
            overflow: hidden;
        }

        .grainient-canvas {
            position: absolute;
            inset: 0;
            display: block;
            width: 100%;
            height: 100%;
        }

        .container {
            position: relative;
            z-index: 1;
            width: 100%;
            max-width: 1100px;
            min-height: 650px;
            display: grid;
            grid-template-columns: 1fr 1fr;
            background: rgba(41, 33, 40, 0.86);
            backdrop-filter: blur(16px);
            border: 1px solid rgba(224, 203, 212, 0.16);
            border-radius: 22px;
            overflow: hidden;
            box-shadow: 0 24px 60px rgba(0, 0, 0, 0.45);
        }

        .visual {
            background:
                linear-gradient(rgba(35,18,29,.45), rgba(35,18,29,.9)),
                url('https://images.unsplash.com/photo-1613977257363-707ba9348227?q=80&w=1200')
                center/cover;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            padding: 45px;
        }

        .brand {
            font-size: 27px;
            font-weight: 800;
            letter-spacing: 4px;
        }

        .visual-text h1 {
            font-size: 36px;
            line-height: 1.3;
            margin-bottom: 15px;
        }

        .visual-text p {
            color: #e0cbd4;
            font-size: 14px;
            line-height: 1.8;
        }

        .login-panel {
            padding: 65px 55px;
            display: flex;
            flex-direction: column;
            justify-content: center;
        }

        .login-panel h2 {
            font-size: 29px;
            margin-bottom: 10px;
        }

        .subtitle {
            color: #b9aab3;
            font-size: 13px;
            margin-bottom: 35px;
        }

        .field {
            margin-bottom: 20px;
        }

        label {
            display: block;
            font-size: 13px;
            margin-bottom: 9px;
        }

        input {
            width: 100%;
            padding: 15px;
            border-radius: 9px;
            border: 1px solid #51414c;
            background: #211b22;
            color: white;
            outline: none;
        }

        input:focus {
            border-color: #b77c8e;
        }

        .remember {
            display: flex;
            align-items: center;
            gap: 9px;
            font-size: 12px;
            color: #c9b8c1;
            margin-bottom: 25px;
        }

        .remember input {
            width: 15px;
            accent-color: #b77c8e;
        }

        .login-btn {
            width: 100%;
            border: none;
            padding: 16px;
            border-radius: 9px;
            background: #9f6479;
            color: white;
            font-size: 14px;
            font-weight: 700;
            cursor: pointer;
        }

        .login-btn:hover {
            background: #b77c8e;
        }

        .error {
            color: #ff9eaa;
            font-size: 12px;
            margin-bottom: 15px;
        }

        .footer {
            margin-top: 35px;
            text-align: center;
            color: #958590;
            font-size: 11px;
        }

        @media(max-width: 750px) {
            .container {
                grid-template-columns: 1fr;
                max-width: 450px;
            }

            .visual {
                min-height: 220px;
                padding: 25px;
            }

            .visual-text h1 {
                font-size: 25px;
            }

            .login-panel {
                padding: 40px 25px;
            }
        }
    </style>
</head>

<body>
<div class="grainient-bg" id="grainientContainer">
    <canvas class="grainient-canvas" id="grainientCanvas" aria-hidden="true"></canvas>
</div>
<div class="container">

    <div class="visual">
        <div class="brand">INNORA.</div>

        <div class="visual-text">
            <h1>Manage Smarter.<br>Live Better.</h1>
            <p>
                A smarter way to manage your boarding house.
                Everything you need, all in one place.
            </p>
        </div>

        <small>SMART KOST MANAGEMENT SYSTEM</small>
    </div>

    <div class="login-panel">
        <h2>Welcome Back</h2>
        <p class="subtitle">Silakan masuk ke akun INNORA kamu.</p>

        @if ($errors->any())
            <div class="error">
                {{ $errors->first() }}
            </div>
        @endif

        <form action="{{ route('login.process') }}" method="POST">
            @csrf

            <div class="field">
                <label>Email Address</label>
                <input type="email" name="email"
                    placeholder="Masukkan email kamu"
                    value="{{ old('email') }}" required>
            </div>

            <div class="field">
                <label>Password</label>
                <input type="password" name="password"
                    placeholder="Masukkan password" required>
            </div>

            <label class="remember">
                <input type="checkbox" name="remember" value="1">
                Remember me
            </label>

            <button type="submit" class="login-btn">
                Sign In →
            </button>
        </form>

        <div class="footer">
            © {{ date('Y') }} INNORA. All rights reserved.
        </div>
    </div>

</div>

<script>
(function () {
    const MAX_COLORS = 8;
    const MAX_STIRS = 24;
    const MAX_TWIRLS = 4;
    const STIR_LIFE = 1.3;
    const STIR_STEP = 0.06;
    const TWIRL_LIFE = 2.6;
    const INTRO_SECONDS = 1.6;
    const LIFT = 0.2;

    const settings = {
        colors: ['#1c171b', '#35232d', '#704456', '#a85f79', '#e0cbd4'],
        type: 0,
        angle: 55,
        bands: 1,
        speed: 1,
        flow: 0.8,
        scale: 1,
        softness: 1,
        silk: 0.35,
        grainAmount: 0.08,
        grainSize: 1.2,
        grainAnimated: true,
        contrast: 1,
        saturation: 1,
        variation: 0,
        interactive: true,
        stir: 1,
        clickSwirl: true,
        intro: true,
        lightMode: false
    };

    const VERTEX = `#version 300 es
out vec2 vUv;
void main() {
  vec2 p = vec2(float((gl_VertexID << 1) & 2), float(gl_VertexID & 2));
  vUv = p;
  gl_Position = vec4(p * 2.0 - 1.0, 0.0, 1.0);
}`;

    const FIELD = `#version 300 es
precision highp float;
precision highp int;
uniform float uAspect;
uniform float uTime;
uniform vec3 uRamp[8];
uniform int uCount;
uniform int uType;
uniform vec2 uDir;
uniform float uExtent;
uniform float uBands;
uniform float uSoftness;
uniform float uFlow;
uniform float uScale;
uniform float uSilk;
uniform vec4 uStir[24];
uniform float uStirWeight[24];
uniform vec4 uTwirl[4];
uniform vec2 uSeed;
uniform float uContrast;
uniform float uSaturation;
uniform float uSettle;
uniform float uReveal;
in vec2 vUv;
out vec4 outColor;

vec2 hash2(vec2 p) {
  vec3 q = fract(vec3(p.xyx) * vec3(0.1031, 0.103, 0.0973));
  q += dot(q, q.yzx + 33.33);
  return fract((q.xx + q.yz) * q.zy) * 2.0 - 1.0;
}

float noise(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * f * (f * (f * 6.0 - 15.0) + 10.0);
  float a = dot(hash2(i), f);
  float b = dot(hash2(i + vec2(1.0, 0.0)), f - vec2(1.0, 0.0));
  float c = dot(hash2(i + vec2(0.0, 1.0)), f - vec2(0.0, 1.0));
  float d = dot(hash2(i + vec2(1.0, 1.0)), f - vec2(1.0, 1.0));
  return 0.5 + 0.5 * mix(mix(a, b, u.x), mix(c, d, u.x), u.y);
}

vec2 drift(vec2 p, float t) {
  vec2 w1 = vec2(
    noise(p * 0.85 + vec2(t * 0.11, t * 0.07)),
    noise(p * 0.85 + vec2(4.1, 1.7) - vec2(t * 0.08, t * 0.12))
  );
  vec2 w2 = vec2(
    noise(p * 1.55 + w1 * 1.8 + vec2(1.3, 7.1) + t * 0.05),
    noise(p * 1.55 + w1 * 1.8 + vec2(6.4, 2.2) - t * 0.06)
  );
  return (w1 - 0.5) * 1.1 + (w2 - 0.5) * 0.55;
}

vec2 warp(vec2 p) {
  vec2 q = p / uScale;
  if (uType == 1) {
    float turn = uTime * 0.35;
    q = mat2(cos(turn), sin(turn), -sin(turn), cos(turn)) * q;
  } else {
    q += vec2(-uDir.y, uDir.x) * uTime * 0.45;
  }
  return p + drift(q + uSeed, uTime) * uFlow * uScale * uSettle;
}

float coord(vec2 p) {
  vec2 w = warp(p);
  return uType == 1 ? 1.0 - length(w) * 1.1 : dot(w, uDir) / uExtent + 0.5;
}

vec3 labToRgb(vec3 lab) {
  float l = lab.x + 0.3963377774 * lab.y + 0.2158037573 * lab.z;
  float m = lab.x - 0.1055613458 * lab.y - 0.0638541728 * lab.z;
  float s = lab.x - 0.0894841775 * lab.y - 1.2914855480 * lab.z;
  l = l * l * l;
  m = m * m * m;
  s = s * s * s;
  return vec3(
    4.0767416621 * l - 3.3077115913 * m + 0.2309699292 * s,
    -1.2684380046 * l + 2.6097574011 * m - 0.3413193965 * s,
    -0.0041960863 * l - 0.7034186147 * m + 1.7076147010 * s
  );
}

vec3 encode(vec3 c) {
  c = clamp(c, 0.0, 1.0);
  return mix(c * 12.92, 1.055 * pow(c, vec3(1.0 / 2.4)) - 0.055, step(0.0031308, c));
}

void main() {
  vec2 p = (vUv - 0.5) * vec2(uAspect, 1.0);
  for (int i = 0; i < 24; i++) {
    float w = uStirWeight[i];
    if (w <= 0.0) continue;
    vec2 d = p - uStir[i].xy;
    p -= uStir[i].zw * w * exp(-dot(d, d) / 0.045);
  }
  for (int i = 0; i < 4; i++) {
    float angle = uTwirl[i].z;
    if (angle == 0.0) continue;
    vec2 d = p - uTwirl[i].xy;
    float a = angle * exp(-dot(d, d) / (uTwirl[i].w * uTwirl[i].w));
    float c = cos(a);
    float s = sin(a);
    p = uTwirl[i].xy + mat2(c, -s, s, c) * d;
  }
  float raw = coord(p);
  float s = raw;
  if (uBands > 1.0) {
    s *= uBands;
    float cycle = floor(s);
    s = fract(s);
    if (mod(cycle, 2.0) > 0.5) s = 1.0 - s;
  }
  s = clamp(s, 0.0, 1.0);
  float scaled = s * float(uCount - 1);
  int index = int(min(floor(scaled), float(uCount - 2)));
  float f = scaled - float(index);
  float edge = max(uSoftness * 0.5, fwidth(scaled) * 0.75);
  float shaped = smoothstep(0.5 - edge, 0.5 + edge, f);
  vec3 from = uRamp[0];
  vec3 to = uRamp[1];
  for (int i = 0; i < 7; i++) {
    if (i == index) {
      from = uRamp[i];
      to = uRamp[i + 1];
    }
  }
  vec3 lab = mix(from, to, shaped);
  if (uSilk > 0.0) {
    vec2 grad = vec2(coord(p + vec2(0.004, 0.0)) - raw, coord(p + vec2(0.0, 0.004)) - raw) / 0.004;
    vec2 slope = grad * sin(3.14159265 * clamp(raw, 0.0, 1.0) * uBands) * uSilk * 4.0;
    vec3 normal = normalize(vec3(-slope, 1.0));
    vec3 light = normalize(vec3(-uDir.y, uDir.x, 1.2));
    float diffuse = dot(normal, light) - light.z;
    lab = uRamp[0] + (lab - uRamp[0]) * (1.0 + (diffuse * 0.35 + max(diffuse, 0.0) * diffuse * 0.6) * uSilk);
  }
  lab = mix(uRamp[0], lab, smoothstep(0.0, 1.0, uReveal * 1.5 - length(vUv - 0.5) * 0.6));
  lab.x = (lab.x - 0.55) * uContrast + 0.55;
  lab.yz *= uSaturation;
  outColor = vec4(encode(labToRgb(lab)), 1.0);
}`;

    const COMPOSITE = `#version 300 es
precision highp float;
uniform sampler2D uField;
uniform float uGrain;
uniform float uGrainSize;
uniform float uFrame;
in vec2 vUv;
out vec4 outColor;

float hash(vec2 p) {
  vec3 q = fract(vec3(p.xyx) * 0.1031);
  q += dot(q, q.yzx + 33.33);
  return fract((q.x + q.y) * q.z);
}

float clump(vec2 p) {
  vec2 i = floor(p);
  vec2 f = fract(p);
  vec2 u = f * f * (3.0 - 2.0 * f);
  return mix(mix(hash(i), hash(i + vec2(1.0, 0.0)), u.x), mix(hash(i + vec2(0.0, 1.0)), hash(i + vec2(1.0, 1.0)), u.x), u.y);
}

void main() {
  vec3 color = texture(uField, vUv).rgb;
  vec2 pixel = gl_FragCoord.xy + uFrame * vec2(17.0, 59.0);
  float fine = hash(pixel) + hash(pixel + 7.13) - 1.0;
  float coarse = (clump(pixel / max(uGrainSize, 1.0)) - 0.5) * 2.0;
  float grain = mix(fine, coarse, clamp(uGrainSize - 1.0, 0.0, 1.0) * 0.8);
  float luma = dot(color, vec3(0.2126, 0.7152, 0.0722));
  color += grain * uGrain * (0.45 + 2.2 * luma * (1.0 - luma));
  outColor = vec4(clamp(color, 0.0, 1.0), 1.0);
}`;

    const clamp = (value, min, max) => Math.min(max, Math.max(min, value));
    const toLinear = value => (value <= 0.04045 ? value / 12.92 : ((value + 0.055) / 1.055) ** 2.4);
    const toLab = ([r, g, b]) => {
        const lr = toLinear(r);
        const lg = toLinear(g);
        const lb = toLinear(b);
        const l = Math.cbrt(0.4122214708 * lr + 0.5363325363 * lg + 0.0514459929 * lb);
        const m = Math.cbrt(0.2119034982 * lr + 0.6806995451 * lg + 0.1073969566 * lb);
        const s = Math.cbrt(0.0883024619 * lr + 0.2817188376 * lg + 0.6299787005 * lb);
        return [
            0.2104542553 * l + 0.793617785 * m - 0.0040720468 * s,
            1.9779984951 * l - 2.428592205 * m + 0.4505937099 * s,
            0.0259040371 * l + 0.7827717662 * m - 0.808675766 * s
        ];
    };

    const compile = (gl, type, source) => {
        const shader = gl.createShader(type);
        if (!shader) return null;
        gl.shaderSource(shader, source);
        gl.compileShader(shader);
        if (gl.getShaderParameter(shader, gl.COMPILE_STATUS)) return shader;
        gl.deleteShader(shader);
        return null;
    };

    const link = (gl, fragmentSource) => {
        const vertex = compile(gl, gl.VERTEX_SHADER, VERTEX);
        const fragment = compile(gl, gl.FRAGMENT_SHADER, fragmentSource);
        const program = gl.createProgram();
        if (!vertex || !fragment || !program) return null;
        gl.attachShader(program, vertex);
        gl.attachShader(program, fragment);
        gl.linkProgram(program);
        gl.deleteShader(vertex);
        gl.deleteShader(fragment);
        if (!gl.getProgramParameter(program, gl.LINK_STATUS)) {
            gl.deleteProgram(program);
            return null;
        }
        const uniforms = {};
        const count = gl.getProgramParameter(program, gl.ACTIVE_UNIFORMS);
        for (let i = 0; i < count; i++) {
            const info = gl.getActiveUniform(program, i);
            if (!info) continue;
            const name = info.name.replace(/\[0\]$/, '');
            uniforms[name] = gl.getUniformLocation(program, name);
        }
        return { program, uniforms };
    };

    const container = document.getElementById('grainientContainer');
    const canvas = document.getElementById('grainientCanvas');
    const gl = canvas?.getContext('webgl2', { alpha: false, antialias: false, depth: false, stencil: false });
    if (!container || !canvas || !gl) return;

    const field = link(gl, FIELD);
    const composite = link(gl, COMPOSITE);
    if (!field || !composite) return;

    const fu = field.uniforms;
    const cu = composite.uniforms;
    const vao = gl.createVertexArray();
    const target = gl.createTexture();
    gl.bindTexture(gl.TEXTURE_2D, target);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MIN_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_MAG_FILTER, gl.LINEAR);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_S, gl.CLAMP_TO_EDGE);
    gl.texParameteri(gl.TEXTURE_2D, gl.TEXTURE_WRAP_T, gl.CLAMP_TO_EDGE);
    const buffer = gl.createFramebuffer();
    const fieldSize = { width: 0, height: 0 };

    const probe = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const parse = value => {
        if (!probe) return [0, 0, 0];
        probe.clearRect(0, 0, 1, 1);
        probe.fillStyle = '#000000';
        probe.fillStyle = String(value);
        probe.fillRect(0, 0, 1, 1);
        const [r, g, b] = probe.getImageData(0, 0, 1, 1).data;
        return [r / 255, g / 255, b / 255];
    };

    const reduce = window.matchMedia?.('(prefers-reduced-motion: reduce)').matches ?? false;
    const view = { width: 1, height: 1, ratio: 1 };
    const ramp = new Float32Array(MAX_COLORS * 3);
    settings.colors.forEach((c, i) => ramp.set(toLab(parse(c)), i * 3));

    const stirs = new Float32Array(MAX_STIRS * 4);
    const stirWeights = new Float32Array(MAX_STIRS);
    const twirls = new Float32Array(MAX_TWIRLS * 4);
    const trail = [];
    const spins = [];
    const pointer = { x: 0.5, y: 0.5, sx: 0.5, sy: 0.5, vx: 0, inside: false, fresh: true };
    let time = 0;
    let introClock = settings.intro && !reduce ? 0 : 1;
    let frameSeed = 0;
    let grainClock = 0;
    let raf = 0;
    let last = 0;

    const draw = () => {
        const aspect = view.width / view.height;
        gl.bindVertexArray(vao);
        gl.disable(gl.BLEND);
        gl.bindFramebuffer(gl.FRAMEBUFFER, buffer);
        gl.viewport(0, 0, fieldSize.width, fieldSize.height);
        gl.useProgram(field.program);
        gl.uniform1f(fu.uAspect, aspect);
        gl.uniform1f(fu.uTime, time);
        gl.uniform3fv(fu.uRamp, ramp);
        gl.uniform1i(fu.uCount, settings.colors.length);
        const radians = (settings.angle * Math.PI) / 180;
        gl.uniform1i(fu.uType, settings.type);
        gl.uniform2f(fu.uDir, Math.sin(radians), Math.cos(radians));
        gl.uniform1f(fu.uExtent, aspect * Math.abs(Math.sin(radians)) + Math.abs(Math.cos(radians)));
        gl.uniform1f(fu.uBands, settings.bands);
        gl.uniform1f(fu.uSoftness, settings.softness);
        gl.uniform1f(fu.uFlow, settings.flow);
        gl.uniform1f(fu.uScale, settings.scale);
        gl.uniform1f(fu.uSilk, settings.silk);
        gl.uniform4fv(fu.uStir, stirs);
        gl.uniform1fv(fu.uStirWeight, stirWeights);
        gl.uniform4fv(fu.uTwirl, twirls);
        gl.uniform2f(fu.uSeed, settings.variation * 3.17, settings.variation * 1.91);
        gl.uniform1f(fu.uContrast, settings.contrast);
        gl.uniform1f(fu.uSaturation, settings.saturation);
        gl.uniform1f(fu.uSettle, introClock * introClock * (3 - 2 * introClock));
        gl.uniform1f(fu.uReveal, introClock);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
        gl.bindFramebuffer(gl.FRAMEBUFFER, null);
        gl.viewport(0, 0, canvas.width, canvas.height);
        gl.useProgram(composite.program);
        gl.activeTexture(gl.TEXTURE0);
        gl.bindTexture(gl.TEXTURE_2D, target);
        gl.uniform1i(cu.uField, 0);
        gl.uniform1f(cu.uGrain, settings.grainAmount);
        gl.uniform1f(cu.uGrainSize, settings.grainSize * view.ratio);
        gl.uniform1f(cu.uFrame, frameSeed);
        gl.drawArrays(gl.TRIANGLES, 0, 3);
    };

    const resize = () => {
        view.width = Math.max(1, container.clientWidth);
        view.height = Math.max(1, container.clientHeight);
        view.ratio = Math.min(window.devicePixelRatio || 1, 2);
        canvas.width = Math.max(1, Math.round(view.width * view.ratio));
        canvas.height = Math.max(1, Math.round(view.height * view.ratio));
        const width = Math.max(1, Math.round(canvas.width / 2));
        const height = Math.max(1, Math.round(canvas.height / 2));
        if (width !== fieldSize.width || height !== fieldSize.height) {
            fieldSize.width = width;
            fieldSize.height = height;
            gl.bindTexture(gl.TEXTURE_2D, target);
            gl.texImage2D(gl.TEXTURE_2D, 0, gl.RGBA8, width, height, 0, gl.RGBA, gl.UNSIGNED_BYTE, null);
            gl.bindFramebuffer(gl.FRAMEBUFFER, buffer);
            gl.framebufferTexture2D(gl.FRAMEBUFFER, gl.COLOR_ATTACHMENT0, gl.TEXTURE_2D, target, 0);
            gl.bindFramebuffer(gl.FRAMEBUFFER, null);
        }
        draw();
        wake();
    };

    const updateTouches = (dt, aspect) => {
        const follow = 1 - Math.exp(-dt / 0.06);
        const px = pointer.sx;
        const py = pointer.sy;
        pointer.sx += (pointer.x - pointer.sx) * follow;
        pointer.sy += (pointer.y - pointer.sy) * follow;
        const vx = ((pointer.sx - px) / dt) * aspect;
        const vy = (pointer.sy - py) / dt;
        pointer.vx = vx;
        const head = trail[0];
        trail.forEach(sample => { if (sample.done) sample.age += dt; });
        if (settings.interactive && pointer.inside && Math.hypot(vx, vy) > 0.02 && !reduce) {
            if (!head || head.done) {
                trail.unshift({ x: 0, y: 0, vx: 0, vy: 0, age: 0, grow: 0, done: false });
                if (trail.length > MAX_STIRS) trail.pop();
            }
            const live = trail[0];
            live.x = (pointer.sx - 0.5) * aspect;
            live.y = pointer.sy - 0.5;
            live.vx = vx;
            live.vy = vy;
            live.grow = Math.min(1, live.grow + dt / STIR_STEP);
            live.done = live.grow >= 1;
        } else if (head) {
            head.done = true;
        }
        while (trail.length && trail[trail.length - 1].age > STIR_LIFE) trail.pop();
        for (let i = 0; i < MAX_STIRS; i++) {
            const sample = trail[i];
            if (!sample) { stirWeights[i] = 0; continue; }
            const fade = 1 - sample.age / STIR_LIFE;
            const cap = Math.min(1, 2.2 / Math.max(Math.hypot(sample.vx, sample.vy), 0.001));
            stirs.set([sample.x, sample.y, sample.vx * cap, sample.vy * cap], i * 4);
            stirWeights[i] = fade * fade * sample.grow * settings.stir * 0.05;
        }
        spins.forEach(spin => { spin.age += dt; });
        while (spins.length && spins[spins.length - 1].age > TWIRL_LIFE) spins.pop();
        for (let i = 0; i < MAX_TWIRLS; i++) {
            const spin = spins[i];
            if (!spin) { twirls[i * 4 + 2] = 0; continue; }
            const k = spin.age / TWIRL_LIFE;
            const envelope = Math.min(1, spin.age / 0.18) * (1 - k) * (1 - k);
            twirls.set([spin.x, spin.y, spin.direction * 2.4 * envelope, 0.16 + 0.1 * Math.min(1, spin.age / 0.5)], i * 4);
        }
    };

    const frame = now => {
        raf = 0;
        if (document.hidden) return;
        const dt = last ? clamp((now - last) / 1000, 0.001, 0.05) : 1 / 60;
        last = now;
        if (!reduce) time += dt * settings.speed * 0.16;
        if (introClock < 1) introClock = Math.min(1, introClock + dt / INTRO_SECONDS);
        grainClock += dt;
        if (settings.grainAnimated && !reduce && grainClock > 1 / 24) {
            grainClock = 0;
            frameSeed = (frameSeed + 1) % 97;
        }
        updateTouches(dt, view.width / view.height);
        draw();
        if ((!reduce && (settings.speed > 0 || settings.grainAnimated)) || introClock < 1 || trail.length > 0 || spins.length > 0) {
            raf = requestAnimationFrame(frame);
        } else {
            last = 0;
        }
    };

    function wake() {
        if (!raf && !document.hidden) raf = requestAnimationFrame(frame);
    }

    const locate = event => {
        const rect = container.getBoundingClientRect();
        const x = (event.clientX - rect.left) / Math.max(1, rect.width);
        const y = 1 - (event.clientY - rect.top) / Math.max(1, rect.height);
        pointer.inside = x >= 0 && x <= 1 && y >= 0 && y <= 1;
        pointer.x = x;
        pointer.y = y;
        if (pointer.fresh || !pointer.inside) {
            pointer.sx = x;
            pointer.sy = y;
            pointer.fresh = false;
        }
    };

    window.addEventListener('resize', resize);
    window.addEventListener('pointermove', e => { locate(e); if (pointer.inside || trail.length) wake(); }, { passive: true });
    window.addEventListener('pointerdown', e => {
        locate(e);
        if (!pointer.inside || !settings.clickSwirl || reduce) return;
        spins.unshift({ x: (pointer.x - 0.5) * (view.width / view.height), y: pointer.y - 0.5, age: 0, direction: pointer.vx < 0 ? 1 : -1 });
        if (spins.length > MAX_TWIRLS) spins.pop();
        wake();
    }, { passive: true });
    document.addEventListener('visibilitychange', () => { last = 0; wake(); });

    resize();
})();
</script>
</body>
</html>
