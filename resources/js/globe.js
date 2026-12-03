import * as THREE from 'three';
import gsap from 'gsap';
import { ScrollTrigger } from 'gsap/ScrollTrigger';

export function initGlobe(hero, { reducedMotion, energy = () => 0 }) {
    const canvas = hero.querySelector('#world-canvas');
    const host = hero.querySelector('[data-world-stage]');
    if (!canvas || !host) return;
    let renderer;
    try { renderer = new THREE.WebGLRenderer({ canvas, alpha:true, antialias:true, powerPreference:'low-power' }); } catch { return; }
    renderer.setPixelRatio(Math.min(devicePixelRatio, 1.5));
    renderer.setClearColor(0x000000, 0);
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.1;
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(38, 1, .1, 60);
    camera.position.set(0, 0, 7.2);
    camera.updateMatrixWorld();
    const world = new THREE.Group(); world.rotation.z = .13; scene.add(world);
    const earthSpin = new THREE.Group(); earthSpin.rotation.y = -2.5; world.add(earthSpin);
    const motion = { light:.55, turn:0 };
    const uniforms = {
        earthMap:{ value:new THREE.Texture() },
        lightPosition:{ value:new THREE.Vector3(-2,3,3) },
        illumination:{ value:motion.light },
        energy:{ value:0 },
    };
    const surface = new THREE.ShaderMaterial({
        uniforms,
        vertexShader:`varying vec2 vUv; varying vec3 vNormal; varying vec3 vPosition;
        void main(){vUv=uv;vNormal=normalize(mat3(modelMatrix)*normal);vec4 p=modelMatrix*vec4(position,1.);vPosition=p.xyz;gl_Position=projectionMatrix*viewMatrix*p;}`,
        fragmentShader:`uniform sampler2D earthMap;uniform vec3 lightPosition;uniform float illumination;uniform float energy;varying vec2 vUv;varying vec3 vNormal;varying vec3 vPosition;
        void main(){
            vec3 tex=texture2D(earthMap,vUv).rgb;
            vec3 normal=normalize(vNormal);
            vec3 lightDirection=normalize(lightPosition-vPosition);
            float sunlight=dot(normal,lightDirection);
            float day=smoothstep(-.35,.65,sunlight);
            vec3 night=tex*.22+vec3(.002,.006,.015);
            vec3 daylight=tex*(1.15+illumination*.35);
            vec3 gold=vec3(1.,.62,.18);
            vec3 color=mix(night,daylight,day);
            color+=gold*pow(max(sunlight,0.),12.)*(.035+energy*.025);
            float rim=pow(1.-max(dot(normal,normalize(cameraPosition-vPosition)),0.),3.);
            color+=vec3(.025,.14,.32)*rim*.3;
            gl_FragColor=vec4(color,1.);
            #include <tonemapping_fragment>
            #include <colorspace_fragment>
        }`,
    });
    const earth = new THREE.Mesh(new THREE.SphereGeometry(1.65,72,48),surface); earthSpin.add(earth);
    const atmosphere = new THREE.Mesh(new THREE.SphereGeometry(1.675,48,32),new THREE.ShaderMaterial({
        transparent:true, side:THREE.BackSide, blending:THREE.AdditiveBlending, depthWrite:false,
        vertexShader:`varying vec3 vNormal;varying vec3 vPosition;void main(){vNormal=normalize(normalMatrix*normal);vec4 p=modelViewMatrix*vec4(position,1.);vPosition=p.xyz;gl_Position=projectionMatrix*p;}`,
        fragmentShader:`varying vec3 vNormal;varying vec3 vPosition;void main(){float rim=pow(1.-abs(dot(normalize(vNormal),normalize(-vPosition))),3.);gl_FragColor=vec4(.16,.46,.9,rim*.28);}`,
    })); world.add(atmosphere);

    const trailPoints = [];
    for (let i=0;i<=220;i++) {
        const t=i/220, latitude=(-65+t*140)*Math.PI/180, longitude=t*Math.PI*4.4;
        trailPoints.push(new THREE.Vector3(Math.cos(latitude)*Math.cos(longitude)*1.677,Math.sin(latitude)*1.677,Math.cos(latitude)*Math.sin(longitude)*1.677));
    }
    const trail = new THREE.Line(new THREE.BufferGeometry().setFromPoints(trailPoints),new THREE.LineBasicMaterial({ color:0xefc66e, transparent:true, opacity:.2 })); earthSpin.add(trail);
    const beacons = [];
    const beaconGeometry = new THREE.SphereGeometry(.018,10,8), beaconMaterial = new THREE.MeshBasicMaterial({ color:0xffd995 });
    for (let i=12;i<220;i+=23) { const beacon=new THREE.Mesh(beaconGeometry,beaconMaterial);beacon.position.copy(trailPoints[i]);earthSpin.add(beacon);beacons.push(beacon); }

    const starPositions = [];
    for(let i=0;i<420;i++) starPositions.push(Math.sin(i*98.2)*6,Math.cos(i*31.7)*4,-3-Math.abs(Math.sin(i*7.1))*3);
    const starsGeometry = new THREE.BufferGeometry(); starsGeometry.setAttribute('position',new THREE.Float32BufferAttribute(starPositions,3));
    const stars = new THREE.Points(starsGeometry,new THREE.PointsMaterial({ color:0xb3c5da,size:.012,transparent:true,opacity:.35,depthWrite:false }));scene.add(stars);
    let frame=0,last=0,elapsed=0,visible=true,disposed=false,ready=false;
    const pointer={ x:0,y:0 };
    const control=host.querySelector('[data-globe-control]');
    const interaction=new AbortController();
    const rotation={ turn:0, tilt:0 };
    let drag;
    const applyRotation=()=>{
        earthSpin.rotation.y=-2.5+rotation.turn+(reducedMotion?0:Math.sin(elapsed*.045)*.18+motion.turn);
        earthSpin.rotation.x=rotation.tilt;
    };
    const draw=()=>renderer.render(scene,camera);
    const lightOrigin=host.querySelector('.gospel-light-origin');
    const beam=host.querySelector('.gospel-illumination-beam');
    const fan=beam?.querySelector('[data-light-fan]');
    const rays=beam?.querySelector('[data-light-rays]');
    const gradient=beam?.querySelector('linearGradient');
    const lightParticles=[...host.querySelectorAll('[data-light-particle]')];
    const lightPulses=[...host.querySelectorAll('[data-light-pulse]')];
    let lightPath;
    const alignGospelLight=bounds=>{
        if(!lightOrigin||!beam)return;
        const origin=lightOrigin.getBoundingClientRect();
        const sourceX=origin.left+origin.width/2-bounds.left;
        const sourceY=origin.top+origin.height/2-bounds.top;
        const target=new THREE.Vector3(-.3,.45,1.56).project(camera);
        const targetX=(target.x+1)*bounds.width/2;
        const targetY=(1-target.y)*bounds.height/2;
        const distance=Math.hypot(targetX-sourceX,targetY-sourceY);
        const spread=Math.min(bounds.width*.15,100);
        const offsetX=-(targetY-sourceY)/distance*spread;
        const offsetY=(targetX-sourceX)/distance*spread;
        lightPath={sourceX,sourceY,targetX,targetY,offsetX,offsetY};
        lightPulses.forEach(pulse=>{pulse.setAttribute('cx',sourceX);pulse.setAttribute('cy',sourceY);});
        beam.setAttribute('viewBox',`0 0 ${bounds.width} ${bounds.height}`);
        fan.setAttribute('d',`M${sourceX},${sourceY} L${targetX+offsetX},${targetY+offsetY} Q${targetX+(targetX-sourceX)*.25},${targetY+(targetY-sourceY)*.25} ${targetX-offsetX},${targetY-offsetY} Z`);
        rays.setAttribute('d',[-.65,0,.65].map(offset=>`M${sourceX},${sourceY} L${targetX+offsetX*offset},${targetY+offsetY*offset}`).join(' '));
        Object.entries({x1:sourceX,y1:sourceY,x2:targetX,y2:targetY}).forEach(([key,value])=>gradient.setAttribute(key,value));
        // Use the same projected page seam for the Earth's actual lighting.
        const sourceRay=new THREE.Vector3(sourceX/bounds.width*2-1,1-sourceY/bounds.height*2,.5).unproject(camera).sub(camera.position).normalize();
        uniforms.lightPosition.value.copy(camera.position).addScaledVector(sourceRay,(3-camera.position.z)/sourceRay.z);
    };
    const resize=()=>{
        if(disposed)return;
        const bounds=host.getBoundingClientRect();
        if(!bounds.width||!bounds.height)return;
        renderer.setSize(bounds.width,bounds.height,false);camera.aspect=bounds.width/bounds.height;camera.updateProjectionMatrix();alignGospelLight(bounds);draw();
        const diameter=bounds.height*1.65/(Math.tan(THREE.MathUtils.degToRad(camera.fov/2))*Math.sqrt(camera.position.lengthSq()-1.65**2));
        if(control){control.style.width=`${diameter}px`;control.style.height=`${diameter}px`;}
    };
    const resizeObserver=new ResizeObserver(resize);resizeObserver.observe(host);resize();
    const render=now=>{
        if(disposed||!visible||document.hidden||!ready){frame=0;return;}
        const delta=Math.min((now-last)/1000,.06);last=now;elapsed+=delta;
        const audioEnergy=Math.min(1,energy());
        uniforms.energy.value=THREE.MathUtils.lerp(uniforms.energy.value,audioEnergy,.1);
        const speaking=hero.dataset.state==='playing';
        uniforms.illumination.value=THREE.MathUtils.lerp(uniforms.illumination.value,motion.light+Number(hero.dataset.lightProgress ?? 0)*.3+(speaking ? .16 : 0),.035);
        applyRotation();
        if(!reducedMotion){
            if(lightPath){
                const {sourceX,sourceY,targetX,targetY,offsetX,offsetY}=lightPath;
                lightParticles.forEach((particle,index)=>{
                    const progress=(elapsed*.17+index/lightParticles.length)%1;
                    const lane=(index%3-1)*.42;
                    particle.setAttribute('cx',sourceX+(targetX+offsetX*lane-sourceX)*progress);
                    particle.setAttribute('cy',sourceY+(targetY+offsetY*lane-sourceY)*progress);
                    particle.setAttribute('opacity',Math.sin(progress*Math.PI)*(.6+audioEnergy*.3));
                });
                lightPulses.forEach((pulse,index)=>{
                    const progress=(elapsed*.32+index*.5)%1;
                    pulse.setAttribute('r',5+progress*25);
                    pulse.setAttribute('opacity',(1-progress)*.35);
                });
            }
            world.rotation.x=THREE.MathUtils.lerp(world.rotation.x,pointer.y*.08,.025);
            world.rotation.y=THREE.MathUtils.lerp(world.rotation.y,pointer.x*.1,.025);
            stars.rotation.z=elapsed*.003;
            beacons.forEach((beacon,index)=>beacon.scale.setScalar(1.1+Math.sin(elapsed*1.4-index*.7)*.3+audioEnergy*.7));
        }
        draw();frame=reducedMotion?0:requestAnimationFrame(render);
    };
    const resume=()=>{if(!disposed&&visible&&!document.hidden&&ready&&!frame){last=performance.now();frame=requestAnimationFrame(render);}};
    const texture=new THREE.TextureLoader().load('/images/earth-blue-marble.jpg',map=>{
        if(disposed){map.dispose();return;}
        map.colorSpace=THREE.SRGBColorSpace;map.anisotropy=Math.min(4,renderer.capabilities.getMaxAnisotropy());
        uniforms.earthMap.value.dispose();uniforms.earthMap.value=map;
        ready=true;host.classList.add('world-ready');if(control)control.hidden=false;resume();
    });
    const rotate=(turn,tilt)=>{
        rotation.turn+=turn;
        rotation.tilt=THREE.MathUtils.clamp(rotation.tilt+tilt,-Math.PI*.4,Math.PI*.4);
        applyRotation();if(reducedMotion||!frame)draw();
    };
    const endDrag=event=>{
        if(!drag||event.pointerId!==drag.id)return;
        drag=undefined;control.classList.remove('is-dragging');
        if(control.hasPointerCapture(event.pointerId))control.releasePointerCapture(event.pointerId);
    };
    if(control){
        const options={signal:interaction.signal};
        control.addEventListener('pointerdown',event=>{
            if(!ready||drag||!event.isPrimary||event.button!==0)return;
            event.preventDefault();control.focus({preventScroll:true});
            drag={id:event.pointerId,x:event.clientX,y:event.clientY,size:control.getBoundingClientRect().width};
            control.setPointerCapture(event.pointerId);control.classList.add('is-dragging');
        },options);
        control.addEventListener('pointermove',event=>{
            if(!drag||event.pointerId!==drag.id)return;
            rotate((event.clientX-drag.x)/drag.size*Math.PI*1.5,(event.clientY-drag.y)/drag.size*Math.PI);
            drag.x=event.clientX;drag.y=event.clientY;
        },options);
        ['pointerup','pointercancel','lostpointercapture'].forEach(type=>control.addEventListener(type,endDrag,options));
        control.addEventListener('keydown',event=>{
            const steps={ArrowLeft:[-.18,0],ArrowRight:[.18,0],ArrowUp:[0,-.12],ArrowDown:[0,.12]};
            if(!steps[event.key]&&event.key!=='Home')return;
            event.preventDefault();
            if(event.key==='Home'){rotation.turn=0;rotation.tilt=0;rotate(0,0);}
            else rotate(...steps[event.key]);
        },options);
    }
    const pointerMove=event=>{const bounds=host.getBoundingClientRect();pointer.x=(event.clientX-bounds.left)/bounds.width-.5;pointer.y=(event.clientY-bounds.top)/bounds.height-.5;};
    if(!reducedMotion)host.addEventListener('pointermove',pointerMove,{passive:true});
    const intersection=new IntersectionObserver(entries=>{visible=entries[0].isIntersecting;resume();},{threshold:.01});intersection.observe(host);
    document.addEventListener('visibilitychange',resume);
    gsap.registerPlugin(ScrollTrigger);
    const animation=gsap.context(()=>{
        if(!reducedMotion)gsap.to(motion,{light:.92,turn:.42,ease:'none',scrollTrigger:{trigger:hero,start:'top top',end:'bottom top',scrub:.8}});
    });
    return ()=>{
        disposed=true;cancelAnimationFrame(frame);animation.revert();resizeObserver.disconnect();intersection.disconnect();interaction.abort();
        if(drag)endDrag({pointerId:drag.id});
        document.removeEventListener('visibilitychange',resume);host.removeEventListener('pointermove',pointerMove);
        const geometries=new Set(),materials=new Set();scene.traverse(object=>{if(object.geometry)geometries.add(object.geometry);if(object.material)(Array.isArray(object.material)?object.material:[object.material]).forEach(material=>materials.add(material));});
        geometries.forEach(geometry=>geometry.dispose());materials.forEach(material=>material.dispose());new Set([texture,uniforms.earthMap.value]).forEach(map=>map.dispose());renderer.dispose();
    };
}
