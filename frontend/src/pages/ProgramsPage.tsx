import { useEffect, useState } from 'react';
import { cmsService } from '../services/cmsService';
import type { CmsProgram } from '../types/cms';

export default function ProgramsPage() {
  const [programs, setPrograms] = useState<CmsProgram[]>([]);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    cmsService.getPrograms()
      .then((res) => setPrograms(res.data))
      .catch(() => setError('Failed to load programs.'))
      .finally(() => setLoading(false));
  }, []);

  return (
    <main className="wrap" style={{ padding: '40px 0 80px' }}>
      <div style={{ textAlign: 'center', maxWidth: 640, margin: '0 auto 40px' }}>
        <div className="section-label centered">OUR INITIATIVES</div>
        <h1 style={{ fontFamily: 'DM Serif Display', fontSize: 'clamp(36px, 5vw, 56px)', color: 'var(--navy)', margin: '14px 0' }}>
          Programs & <em>Projects</em>
        </h1>
        <p style={{ color: 'var(--muted)', fontSize: 14 }}>
          Community-focused disaster relief, youth kit distributions, and neighborhood communication networks.
        </p>
      </div>

      {loading ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>Loading programs...</div>
      ) : error ? (
        <div style={{ textAlign: 'center', padding: '40px 0', color: 'var(--red)' }}>{error}</div>
      ) : programs.length === 0 ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>No programs published yet.</div>
      ) : (
        <div style={{ display: 'flex', flexDirection: 'column', gap: 36 }}>
          {programs.map((p, idx) => (
            <article
              key={p.id}
              style={{
                background: '#fff',
                border: '1px solid var(--line)',
                borderRadius: 12,
                overflow: 'hidden',
                display: 'grid',
                gridTemplateColumns: p.featured_image_url ? '1fr 1fr' : '1fr',
                gap: 0,
              }}
            >
              {p.featured_image_url && (
                <div style={{ minHeight: 280, order: idx % 2 === 1 ? 2 : 1 }}>
                  <img src={p.featured_image_url} alt={p.title} style={{ width: '100%', height: '100%', objectFit: 'cover' }} />
                </div>
              )}
              <div style={{ padding: '36px 32px', display: 'flex', flexDirection: 'column', justifyContent: 'center', order: idx % 2 === 1 ? 1 : 2 }}>
                <div style={{ display: 'flex', gap: 10, alignItems: 'center', marginBottom: 12 }}>
                  <span className={`badge ${p.program_status === 'active' ? 'badge-green' : p.program_status === 'planned' ? 'badge-blue' : 'badge-yellow'}`}>
                    {p.program_status}
                  </span>
                  <span style={{ fontSize: 11, fontWeight: 700, color: 'var(--muted)', letterSpacing: 1 }}>PROGRAM TRACK</span>
                </div>

                <h2 style={{ fontFamily: 'DM Serif Display', fontSize: 28, color: 'var(--navy)', margin: '0 0 14px' }}>
                  {p.title}
                </h2>

                <div style={{ fontSize: 14, color: 'var(--muted)', lineHeight: 1.7, marginBottom: 18 }} dangerouslySetInnerHTML={{ __html: p.description }} />

                {p.objectives && (
                  <div style={{ background: '#fff9ee', borderLeft: '3px solid var(--gold)', padding: '12px 16px', borderRadius: 4 }}>
                    <strong style={{ fontSize: 12, textTransform: 'uppercase', letterSpacing: 1, color: 'var(--navy)', display: 'block', marginBottom: 6 }}>
                      Key Objectives:
                    </strong>
                    <ul style={{ margin: 0, paddingLeft: 18, fontSize: 13, color: 'var(--ink)', lineHeight: 1.6 }}>
                      {(p.objectives_list || p.objectives.split('\n')).filter(Boolean).map((obj, i) => (
                        <li key={i}>{obj.replace(/^[•\-\*]\s*/, '')}</li>
                      ))}
                    </ul>
                  </div>
                )}
              </div>
            </article>
          ))}
        </div>
      )}
    </main>
  );
}
