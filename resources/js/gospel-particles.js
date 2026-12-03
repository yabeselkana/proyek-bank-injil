import * as THREE from 'three';

export function initParticles(hero, { reducedMotion, energy }) {
    const canvas = hero.querySelector('#gospel-particles');
    if (!canvas) return;
    let renderer;
    try { renderer = new THREE.WebGLRenderer({ canvas, alpha: true, antialias: false, powerPreference: 'low-power' }); } catch { return; }
    renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
    renderer.setClearColor(0x000000, 0);
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(42, 1, .1, 80); camera.position.z = 7.4;
    const mobile = hero.clientWidth < 700;
    const count = reducedMotion ? 3600 : mobile ? 8500 : 16000;
    const positions = new Float32Array(count * 3), targets = new Float32Array(count * 3), seeds = new Float32Array(count);
    for (let i = 0; i < count; i++) {
        const angle = i * 2.399963;
        const y = 1 - (i / (count - 1)) * 2;
        const radius = Math.sqrt(1 - y * y);
        const depth = 1.6 + Math.sin(i * 67.12) * .34;
        positions[i*3] = Math.cos(angle) * radius * depth * 1.55;
        positions[i*3+1] = y * depth;
        positions[i*3+2] = Math.sin(angle) * radius * depth;
        const a = ((Math.sin(i * 127.1) + 1) / 2), b = ((Math.sin(i * 311.7) + 1) / 2), c = Math.sin(i * 74.7);
        const vertical = i % 3 !== 0;
        targets[i*3] = vertical ? (a - .5) * .3 : (a - .5) * 2.05;
        targets[i*3+1] = vertical ? (b - .5) * 2.8 : .45 + (b - .5) * .3;
        targets[i*3+2] = c * .25;
        seeds[i] = a;
    }
    const geometry = new THREE.BufferGeometry();
    geometry.setAttribute('position', new THREE.BufferAttribute(positions, 3));
    geometry.setAttribute('aTarget', new THREE.BufferAttribute(targets, 3));
    geometry.setAttribute('aSeed', new THREE.BufferAttribute(seeds, 1));
    const uniforms = { uTime: { value: 0 }, uEnergy: { value: 0 }, uAwake: { value: 0 }, uPixelRatio: { value: renderer.getPixelRatio() } };
    const material = new THREE.ShaderMaterial({
        uniforms, transparent: true, depthWrite: false, blending: THREE.AdditiveBlending,
        vertexShader: `attribute vec3 aTarget;attribute float aSeed;uniform float uTime;uniform float uEnergy;uniform float uAwake;uniform float uPixelRatio;varying float vSeed;varying float vLight;
        void main(){vSeed=aSeed;vec3 p=position;float t=uTime*.23;p.x+=sin(p.y*3.+t+aSeed*9.)*.12;p.y+=cos(p.x*2.8-t+aSeed*5.)*.12;p=mix(p,aTarget,uAwake*.28);p+=normalize(p)*uEnergy*.16*sin(aSeed*30.+uTime*2.);vec4 mv=modelViewMatrix*vec4(p,1.);gl_Position=projectionMatrix*mv;gl_PointSize=clamp((1.2+aSeed*1.7+uEnergy*1.5)*uPixelRatio*4.5/-mv.z,1.,4.);vLight=.4+aSeed*.6+uAwake*.25+uEnergy*.2;}`,
        fragmentShader: `varying float vSeed;varying float vLight;void main(){float d=length(gl_PointCoord-.5);if(d>.5)discard;float a=smoothstep(.5,.02,d);vec3 blue=vec3(.25,.51,.8);vec3 gold=vec3(.98,.76,.39);vec3 col=mix(blue,gold,smoothstep(.35,.8,vSeed));gl_FragColor=vec4(col*vLight,a*vLight);}`,
    });
    const cloud = new THREE.Points(geometry, material); cloud.rotation.z = .13; scene.add(cloud);
    const starGeometry = new THREE.BufferGeometry();
    const starPositions = new Float32Array(600 * 3);
    for (let i=0;i<600;i++){starPositions[i*3]=Math.sin(i*98.2)*6;starPositions[i*3+1]=Math.cos(i*31.7)*4;starPositions[i*3+2]=-3-Math.abs(Math.sin(i*7.1))*3;}
    starGeometry.setAttribute('position',new THREE.BufferAttribute(starPositions,3));
    const stars = new THREE.Points(starGeometry,new THREE.PointsMaterial({color:0x829db8,size:.014,transparent:true,opacity:.25,depthWrite:false}));scene.add(stars);
    const pointer = { x: 0, y: 0 };
    const onPointer = event => { const rect = hero.getBoundingClientRect(); pointer.x=(event.clientX-rect.left)/rect.width-.5;pointer.y=(event.clientY-rect.top)/rect.height-.5; };
    if(!reducedMotion)hero.addEventListener('pointermove',onPointer,{passive:true});
    let frame=0, last=0, visible=true, elapsed=0, disposed=false;
    const resize=()=>{if(disposed)return;const rect=hero.getBoundingClientRect();renderer.setSize(rect.width,rect.height,false);camera.aspect=rect.width/rect.height;camera.position.z=rect.width<700?9.5:7.4;camera.updateProjectionMatrix();renderer.render(scene,camera);};
    const resizeObserver=new ResizeObserver(resize);resizeObserver.observe(hero);resize();
    hero.classList.add('particles-ready');
    const render=now=>{
        if(disposed||!visible||document.hidden){frame=0;return;}
        const delta=Math.min((now-last)/1000,.06);last=now;elapsed+=delta;
        uniforms.uTime.value=reducedMotion?0:elapsed;
        uniforms.uEnergy.value=THREE.MathUtils.lerp(uniforms.uEnergy.value,energy(),.12);
        uniforms.uAwake.value=THREE.MathUtils.lerp(uniforms.uAwake.value,hero.dataset.state==='playing'?1:0,.025);
        if(!reducedMotion){cloud.rotation.y=elapsed*.035+pointer.x*.16;cloud.rotation.x=pointer.y*.08;}
        renderer.render(scene,camera);
        frame=reducedMotion?0:requestAnimationFrame(render);
    };
    const resume=()=>{if(!disposed&&visible&&!document.hidden&&!frame){last=performance.now();frame=requestAnimationFrame(render);}};
    const visibilityObserver=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;resume();},{threshold:.01});visibilityObserver.observe(hero);
    document.addEventListener('visibilitychange',resume);resume();
    return ()=>{disposed=true;cancelAnimationFrame(frame);resizeObserver.disconnect();visibilityObserver.disconnect();document.removeEventListener('visibilitychange',resume);hero.removeEventListener('pointermove',onPointer);geometry.dispose();material.dispose();starGeometry.dispose();stars.material.dispose();renderer.dispose();};
}
