import { useEffect, useState } from 'react';
import { cmsService } from '../services/cmsService';
import type { CmsPage } from '../types/cms';

type Props = {
  slug: string;
  navigate: (path: string) => void;
};

export default function DynamicPage({ slug, navigate }: Props) {
  const [page, setPage] = useState<CmsPage | null>(null);
  const [loading, setLoading] = useState(true);
  const [error, setError] = useState('');

  useEffect(() => {
    setLoading(true);
    cmsService.getPageBySlug(slug)
      .then(setPage)
      .catch(() => setError('Page not found or has been unpublished.'))
      .finally(() => setLoading(false));
  }, [slug]);

  if (loading) {
    return <main className="wrap" style={{ padding: '80px 0', textAlign: 'center', color: 'var(--muted)' }}>Loading page...</main>;
  }

  if (error || !page) {
    return (
      <main className="wrap" style={{ padding: '80px 0', textAlign: 'center' }}>
        <h2 style={{ fontFamily: 'DM Serif Display', color: 'var(--navy)' }}>Page Not Found</h2>
        <p style={{ color: 'var(--muted)', margin: '12px 0 24px' }}>{error || 'This page does not exist.'}</p>
        <button className="button button-red" onClick={() => navigate('/')}>Return Home</button>
      </main>
    );
  }

  return (
    <main className="wrap" style={{ padding: '40px 0 80px', maxWidth: 860 }}>
      <button onClick={() => navigate('/')} className="plain-link" style={{ marginBottom: 20 }}>
        ← Home
      </button>

      <div className="section-label">PAGE</div>
      <h1 style={{ fontFamily: 'DM Serif Display', fontSize: 'clamp(36px, 5vw, 56px)', color: 'var(--navy)', margin: '14px 0 20px' }}>
        {page.title}
      </h1>

      {page.description && (
        <p style={{ fontSize: 16, lineHeight: 1.7, color: 'var(--muted)', marginBottom: 28, fontStyle: 'italic' }}>
          {page.description}
        </p>
      )}

      {page.featured_image_url && (
        <img
          src={page.featured_image_url}
          alt={page.title}
          style={{ width: '100%', maxHeight: 420, objectFit: 'cover', borderRadius: 8, marginBottom: 32, border: '1px solid var(--line)' }}
        />
      )}

      <div
        style={{ fontSize: 15, lineHeight: 1.8, color: 'var(--ink)' }}
        dangerouslySetInnerHTML={{ __html: page.content }}
      />
    </main>
  );
}
