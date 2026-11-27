import { useEffect, useState } from 'react';
import { cmsService } from '../services/cmsService';
import type { CmsEvent } from '../types/cms';

type Props = {
  navigate: (path: string) => void;
  selectedId?: number;
};

export default function EventsPage({ selectedId }: Props) {
  const [events, setEvents] = useState<CmsEvent[]>([]);
  const [filter, setFilter] = useState<'all' | 'upcoming' | 'past'>('upcoming');
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    setLoading(true);
    setError('');
    cmsService.getEvents(filter === 'all' ? '' : filter)
      .then((res) => setEvents(res.data))
      .catch(() => setError('Failed to load events.'))
      .finally(() => setLoading(false));
  }, [filter, selectedId]);

  return (
    <main className="wrap" style={{ padding: '40px 0 80px' }}>
      <div style={{ textAlign: 'center', maxWidth: 640, margin: '0 auto 36px' }}>
        <div className="section-label centered">JOIN IN ACTION</div>
        <h1 style={{ fontFamily: 'DM Serif Display', fontSize: 'clamp(36px, 5vw, 56px)', color: 'var(--navy)', margin: '14px 0' }}>
          Events & <em>Activities</em>
        </h1>
        <p style={{ color: 'var(--muted)', fontSize: 14 }}>
          From volunteer packing days to preparedness assemblies, find out where the community is gathering next.
        </p>

        <div style={{ display: 'inline-flex', gap: 6, background: '#f5ead8', padding: 4, borderRadius: 6, marginTop: 18 }}>
          <button
            className={`btn btn-sm ${filter === 'upcoming' ? 'btn-red' : 'btn-outline'}`}
            style={{ border: 'none' }}
            onClick={() => setFilter('upcoming')}
          >
            Upcoming
          </button>
          <button
            className={`btn btn-sm ${filter === 'past' ? 'btn-red' : 'btn-outline'}`}
            style={{ border: 'none' }}
            onClick={() => setFilter('past')}
          >
            Past Events
          </button>
          <button
            className={`btn btn-sm ${filter === 'all' ? 'btn-red' : 'btn-outline'}`}
            style={{ border: 'none' }}
            onClick={() => setFilter('all')}
          >
            All
          </button>
        </div>
      </div>

      {loading ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>Loading events...</div>
      ) : error ? (
        <div style={{ textAlign: 'center', padding: '40px 0', color: 'var(--red)' }}>{error}</div>
      ) : events.length === 0 ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>No events listed under this category.</div>
      ) : (
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(320px, 1fr))', gap: 24 }}>
          {events.map((e) => (
            <div
              key={e.id}
              style={{
                background: '#fff',
                border: '1px solid var(--line)',
                borderRadius: 8,
                overflow: 'hidden',
                display: 'flex',
                flexDirection: 'column',
              }}
            >
              {e.cover_image_url ? (
                <img src={e.cover_image_url} alt={e.title} style={{ height: 180, width: '100%', objectFit: 'cover' }} />
              ) : (
                <div style={{ height: 120, background: '#eef3fc', display: 'grid', placeItems: 'center', color: 'var(--navy)', fontSize: 28 }}>📅</div>
              )}
              <div style={{ padding: 22, flex: 1, display: 'flex', flexDirection: 'column', justifyContent: 'space-between' }}>
                <div>
                  <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'center', marginBottom: 10 }}>
                    <span style={{ fontSize: 11, fontWeight: 800, color: 'var(--red)', letterSpacing: 1 }}>
                      {new Date(e.event_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
                    </span>
                    <span className={`badge ${e.event_status === 'upcoming' ? 'badge-blue' : e.event_status === 'completed' ? 'badge-green' : 'badge-red'}`} style={{ fontSize: 10 }}>
                      {e.event_status}
                    </span>
                  </div>

                  <h3 style={{ fontSize: 18, color: 'var(--navy)', marginBottom: 6 }}>{e.title}</h3>
                  <div style={{ fontSize: 12, color: 'var(--muted)', marginBottom: 12 }}>
                    📍 {e.location} · ⏰ {new Date(e.event_date).toLocaleTimeString('en-US', { hour: 'numeric', minute: '2-digit' })}
                  </div>

                  <div style={{ fontSize: 13, color: 'var(--ink)', lineHeight: 1.6 }} dangerouslySetInnerHTML={{ __html: e.description }} />
                </div>
              </div>
            </div>
          ))}
        </div>
      )}
    </main>
  );
}
