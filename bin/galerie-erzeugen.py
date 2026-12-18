# Erzeugt die Galeriebilder als Ausschnitte des Original-Produktbilds (keine KI, keine neuen Ansichten).
# Aufruf: python3 bin/galerie-erzeugen.py <ordner-mit-WS-xxxx.png> <zielordner>
import sys, os, json, numpy as np
from PIL import Image, ImageFilter
src, out = sys.argv[1], sys.argv[2]  # Ordner mit den 960-px-PNGs, Zielordner
os.makedirs(out, exist_ok=True)
W,H=960,720

def bbox(im):
    a=np.asarray(im.convert('L'))
    m=a<235
    ys,xs=np.where(m)
    return xs.min(),ys.min(),xs.max(),ys.max()

def crop43(im,cx,cy,w):
    h=w*3/4
    x0=min(max(cx-w/2,0),W-w); y0=min(max(cy-h/2,0),H-h)
    c=im.crop((round(x0),round(y0),round(x0+w),round(y0+h))).resize((W,H),Image.LANCZOS)
    return c.filter(ImageFilter.UnsharpMask(radius=1.2,percent=60,threshold=2))

ansichten=[]
res={}
for f in sorted(os.listdir(src)):
    sku=f[:-4]; im=Image.open(f'{src}/{f}').convert('RGB')
    x0,y0,x1,y1=bbox(im); bw,bh=x1-x0,y1-y0; cx,cy=(x0+x1)/2,(y0+y1)/2
    # Breite des Ausschnitts: höchstens halbe Zoomstufe 2 (480 px Original), damit es scharf bleibt
    nah=max(bw*1.08, bh*1.08*4/3, 480)
    det=max(bw*0.55, 480)
    views=[('Nahaufnahme', crop43(im,cx,cy,min(nah,W)))]
    if bw >= 1.7*det:   # breit genug für zwei getrennte Ausschnitte
        views.append(('Detail links', crop43(im,x0+det/2,cy,det)))
        views.append(('Detail rechts', crop43(im,x1-det/2,cy,det)))
    else:
        views.append(('Detail', crop43(im,cx,cy,det)))
    if not sku.startswith('WS-4'):   # Schuhe: Sohle und Ferse; Zubehör hat keine
        views.append(('Sohlenrand', crop43(im,cx,y1-det*3/8+bh*0.04,det)))
    res[sku]=[]
    for n,(label,img) in enumerate(views, start=2):
        p=f'{out}/{sku}_{n}.webp'; img.save(p,'WEBP',quality=82,method=6)
        res[sku].append({'bild':f'/img/{sku}_{n}.webp','ansicht':label})
json.dump(res,open(f'{out}/galerie.json','w'),ensure_ascii=False,indent=2)
