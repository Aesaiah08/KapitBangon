import { useEffect, useState } from 'react';
import { cmsService } from '../services/cmsService';
import type { NewsArticle } from '../types/cms';

type Props = {
  navigate: (path: string) => void;
  selectedSlug?: string;
};

export default function NewsPage({ navigate, selectedSlug }: Props) {
  const [articles, setArticles] = useState<NewsArticle[]>([]);
  const [currentArticle, setCurrentArticle] = useState<NewsArticle | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');
  const [search, setSearch] = useState('');

  useEffect(() => {
    if (selectedSlug) {
      setLoading(true);
      cmsService.getNewsBySlug(selectedSlug)
        .then(setCurrentArticle)
        .catch(() => setError('Article not found.'))
        .finally(() => setLoading(false));
    } else {
      loadList();
    }
  }, [selectedSlug]);

  const loadList = (searchTerm = '') => {
    setLoading(true);
    setError('');
    cmsService.getNews(1, searchTerm)
      .then((res) => {
        setArticles(res.data);
        setCurrentArticle(null);
      })
      .catch(() => setError('Failed to load news articles.'))
      .finally(() => setLoading(false));
  };

  const handleSearch = (e: React.FormEvent) => {
    e.preventDefault();
    loadList(search);
  };

  if (selectedSlug && currentArticle) {
    return (
      <main className="wrap" style={{ padding: '40px 0 80px', maxWidth: 800 }}>
        <button onClick={() => navigate('/news')} className="plain-link" style={{ marginBottom: 20 }}>
          ← Back to All News
        </button>

        <div className="section-label">NEWS & UPDATES</div>
        <h1 style={{ fontFamily: 'DM Serif Display', fontSize: 'clamp(32px, 4vw, 48px)', color: 'var(--navy)', margin: '14px 0' }}>
          {{ ...currentArticle }.title}
        </h1>

        <div style={{ fontSize: 13, color: 'var(--muted)', marginBottom: 24 }}>
          Published {currentArticle.published_at ? new Date(currentArticle.published_at).toLocaleDateString('en-US', { month: 'long', day: 'numeric', year: 'numeric' }) : ''}
          {currentArticle.author && ` · by ${currentArticle.author.name}`}
        </div>

        {currentArticle.featured_image_url && (
          <img
            src={currentArticle.featured_image_url}
            alt={currentArticle.title}
            style={{ width: '100%', maxHeight: 420, objectFit: 'cover', borderRadius: 8, marginBottom: 28, border: '1px solid var(--line)' }}
          />
        )}

        <div
          style={{ fontSize: 15, lineHeight: 1.8, color: 'var(--ink)' }}
          dangerouslySetInnerHTML={{ __html: currentArticle.content }}
        />
      </main>
    );
  }

  return (
    <main className="wrap" style={{ padding: '40px 0 80px' }}>
      <div style={{ textAlign: 'center', maxWidth: 640, margin: '0 auto 40px' }}>
        <div className="section-label centered">STORIES & UPDATES</div>
        <h1 style={{ fontFamily: 'DM Serif Display', fontSize: 'clamp(36px, 5vw, 56px)', color: 'var(--navy)', margin: '14px 0' }}>
          News & <em>Announcements</em>
        </h1>
        <p style={{ color: 'var(--muted)', fontSize: 14 }}>
          Discover the latest stories, community outreach drives, and milestones from KapItBangon.
        </p>

        <form onSubmit={handleSearch} style={{ display: 'flex', gap: 10, marginTop: 20, justifyContent: 'center' }}>
          <input
            type="text"
            placeholder="Search news..."
            value={search}
            onChange={(e) => setSearch(e.target.value)}
            style={{ padding: '10px 16px', border: '1px solid var(--line)', borderRadius: 4, width: 260, fontSize: 13 }}
          />
          <button type="submit" className="button button-red" style={{ padding: '10px 18px' }}>Search</button>
        </form>
      </div>

      {loading ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>Loading news articles...</div>
      ) : error ? (
        <div style={{ textAlign: 'center', padding: '40px 0', color: 'var(--red)' }}>{error}</div>
      ) : articles.length === 0 ? (
        <div style={{ textAlign: 'center', padding: '60px 0', color: 'var(--muted)' }}>No articles found.</div>
      ) : (
        <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fill, minmax(320px, 1fr))', gap: 28 }}>
          {articles.map((item) => (
            <article
              key={item.id}
              onClick={() => navigate(`/news/${item.slug}`)}
              style={{
                background: '#fff',
                border: '1px solid var(--line)',
                borderRadius: 8,
                overflow: 'hidden',
                cursor: 'pointer',
                display: 'flex',
                flexDirection: 'column',
                transition: 'transform .2s, box-shadow .2s',
              }}
            >
              {item.featured_image_url ? (
                <img src={item.featured_image_url} alt={item.title} style={{ height: 180, width: '100%', objectFit: 'cover' }} />
              ) : (
                <div style={{ height: 140, background: '#ffe3d3', display: 'grid', placeItems: 'center', color: 'var(--red)', fontSize: 32 }}>✿</div>
              )}
              <div style={{ padding: 22, flex: 1, display: 'flex', flexDirection: 'column', justifyContent: 'space-between' }}>
                <div>
                  <div style={{ fontSize: 11, fontWeight: 700, color: 'var(--red)', letterSpacing: 1, marginBottom: 8 }}>
                    {item.published_at ? new Date(item.published_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'UPDATE'}
                  </div>
                  <h3 style={{ fontSize: 18, color: 'var(--navy)', lineHeight: 1.3, marginBottom: 8 }}>{item.title}</h3>
                  <p style={{ fontSize: 13, color: 'var(--muted)', lineHeight: 1.6 }}>{item.description || ''}</p>
                </div>
                <span className="plain-link" style={{ marginTop: 14, alignSelf: 'flex-start', padding: 0 }}>
                  Read story <span>→</span>
                </span>
              </div>
            </article>
          ))}
        </div>
      )}
    </main>
  );
}
