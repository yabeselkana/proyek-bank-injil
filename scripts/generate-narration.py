"""Generate the bundled Indonesian intro. Requires edge-tts in .runtime/tts-packages."""
import asyncio
import json
import sys
from pathlib import Path

ROOT = Path(__file__).resolve().parent.parent
sys.path.insert(0, str(ROOT / '.runtime' / 'tts-packages'))
import edge_tts

async def main():
    text = (ROOT / 'resources/audio/narration-id.txt').read_text(encoding='utf-8')
    output = ROOT / 'public/audio'
    output.mkdir(parents=True, exist_ok=True)
    cues = []
    with (output / 'bank-injil-intro.mp3').open('wb') as audio:
        async for chunk in edge_tts.Communicate(text, 'id-ID-ArdiNeural', rate='-5%').stream():
            if chunk['type'] == 'audio':
                audio.write(chunk['data'])
            elif chunk['type'] in ('SentenceBoundary', 'WordBoundary'):
                cues.append({'start': chunk['offset'] / 10_000_000, 'duration': chunk['duration'] / 10_000_000, 'text': chunk['text']})
    (output / 'bank-injil-intro.json').write_text(json.dumps(cues, ensure_ascii=False), encoding='utf-8')
    print(json.dumps({'file': 'public/audio/bank-injil-intro.mp3', 'bytes': (output / 'bank-injil-intro.mp3').stat().st_size, 'cues': len(cues)}))

asyncio.run(main())
