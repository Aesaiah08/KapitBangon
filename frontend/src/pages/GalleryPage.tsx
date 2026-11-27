import { useEffect, useState } from 'react';
import { cmsService } from '../services/cmsService';
import type { GalleryPhoto } from '../types/cms';

export default function GalleryPage() {
  const [photos, setPhotos] = useState<GalleryPhoto[]>([]);
  const [categories, setCategories] = useState<string[]>([]);
  const [category, setCategory] = useState<string>('All');
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [activePhoto, setActivePhoto] = useState<GalleryPhoto | null>(null);

  useEffect(() => {
    setLoading(true);
    cmsService.getGallery(category === 'All' ? '' : category)
      .then((res) => {
        setPhotos(res.data);
        if (res.categories && res.categories.length > 0) {
          setCategories(['All', ...res.categories]);
        }
      })
      .catch(() => setError('Failed to load gallery photos.'))
      .finally(() => setLoading(false));
  }, [category]);

  return (
    <main className="wrap" style={{ padding: '40px 0 80px' }}>
      <div style={{ textAlign: 'center', maxWidth: 640, margin: '0 auto 36px' }}>
        <div className="section-label centered">CARE IN PICTURES</div>
        <h1 style={{ fontFamily: 'DM Serif Display', fontSize: 'clamp(36px, 5vw, 56px)', color: 'var(--navy)', margin: '14px 0' }}>
          Community <em>Gallery</em>
        </h1>
        <p style={{ color: 'var(--muted)', fontSize: 14 }}>
          Snapshots from relief operations, distribution drives, community consultations, and volunteer efforts across the Philippines.
        </p>

        {categories.length > 1 && (
          <div style={{ display: 'flex', gap: 8, justifyContent: 'center', flexWrap: 'wrap', marginTop: 18 }}>
            {categories.map((c) => (
              <button
                key={c}
                className={`btn btn-sm ${category === c ? 'btn-red' : 'btn-outline'}`}
                onClick={() => setCategory(c)}
              >
                {{ ...{ c } }.c}
              </button>
            ))}
          </div>
        )}
      </div>

      {loading ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>Loading photos...</div>
      ) : error ? (
        <div style={{ textAlign: 'center', padding: '40px 0', color: 'var(--red)' }}>{error}</div>
      ) : photos.length === 0 ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>No photos found in this category.</div>
      ) : (
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(280px, 1fr))', gap: 20 }}>
          {photos.map((p) => (
            <div
              key={p.id}
              onClick={() => setActivePhoto(p)}
              style={{
                background: '#fff',
                border: '1px solid var(--line)',
                borderRadius: 8,
                overflow: 'hidden',
                cursor: 'pointer',
                transition: 'transform .2s',
              }}
            >
              <div style={{ height: 210, overflow: 'hidden', background: '#f5ead8' }}>
                <img
                  src={p.image_url}
                  alt={p.title}
                  style={{ width: '100%', height: '100%', objectFit: 'cover', transition: 'transform .3s' }}
                  onMouseEnter={(e) => { e.currentTarget.style.transform = 'scale(1.04)'; }}
                  onMouseLeave={(e) => { e.currentTarget.style.transform = 'scale(1)'; }}
                />
              </div>
              <div style={{ padding: 14 }}>
                <span className="badge badge-blue" style={{ fontSize: 9 }}>{p.category}</span>
                <h4 style={{ fontSize: 14, color: 'var(--navy)', margin: '6px 0 4px' }}>{p.title}</h4>
                {p.description && <p style={{ fontSize: 12, color: 'var(--muted)' }}>{p.description}</p>}
              </div>
            </div>
          ))}
        </div>
      )}

      {/* Lightbox */}
      {activePhoto && (
        <div
          role="presentation"
          onClick={() => setActivePhoto(null)}
          style={{
            position: 'fixed',
            inset: 0,
            background: 'rgba(20,48,106,.85)',
            zIndex: 9999,
            display: 'grid',
            placeItems: 'center',
            padding: 20,
          }}
        >
          <div
            onClick={(e) => e.stopPropagation()}
            style={{ background: '#fff', borderRadius: 8, overflow: 'hidden', maxWidth: 800, width: '100%' }}
          >
            <img src={activePhoto.image_url} alt={activePhoto.title} style={{ width: '100%', maxHeight: '70vh', objectFit: 'contain', background: '#000' }} />
            <div style={{ padding: 20, display: 'flex', justifyContent: 'space-between', alignItems: 'center' }}>
              <div>
                <span className="badge badge-blue">{activePhoto.category}</span>
                <h3 style={{ fontSize: 16, color: 'var(--navy)', margin: '6px 0 4px' }}>{activePhoto.title}</h3>
                {activePhoto.description && <p style={{ fontSize: 13, color: 'var(--muted)' }}>{activePhoto.description}</p>}
              </div>
              <button className="btn btn-outline btn-sm" onClick={() => setActivePhoto(null)}>Close ✕</button>
            </div>
          </div>
        </div>
      )}
    </main>
  );
}
