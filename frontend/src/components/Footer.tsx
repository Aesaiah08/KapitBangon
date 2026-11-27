import type { CmsPage, WebsiteSettings } from '../types/cms';

type FooterProps = {
  navigate: (path: string, sectionId?: string) => void;
  onDonate: () => void;
  settings?: WebsiteSettings | null;
  pages?: CmsPage[];
};

function Footer({ navigate, onDonate, settings, pages = [] }: FooterProps) {
  const orgName = settings?.organization_name || 'KapItBangon';
  const tagline = settings?.tagline || 'Hold on. Rise together.';
  const footerText = settings?.footer_text || `© ${new Date().getFullYear()} ${orgName} · A community-centered initiative supporting Filipino communities.`;

  return (
    <footer className="footer">
      <div className="footer-main">
        <a className="brand footer-brand" href="#/" onClick={(e) => { e.preventDefault(); navigate('/'); }}>
          {settings?.logo_url ? (
            <img src={settings.logo_url} alt={orgName} style={{ height: 32, objectFit: 'contain' }} />
          ) : (
            <span className="brand-symbol">✿</span>
          )}
          <span>{orgName}</span>
        </a>
        <p>{tagline}</p>

        {pages.length > 0 && (
          <div style={{ display: 'flex', gap: 16, flexWrap: 'wrap', margin: '8px 0 12px' }}>
            {pages.map((p) => (
              <a
                key={p.id}
                href={`#/pages/${p.slug}`}
                onClick={(e) => { e.preventDefault(); navigate(`/pages/${p.slug}`); }}
                style={{ color: '#dbe4f7', fontSize: 12, textDecoration: 'underline' }}
              >
                {p.title}
              </a>
            ))}
          </div>
        )}

        {settings?.social_links && (
          <div style={{ display: 'flex', gap: 14, margin: '8px 0 16px' }}>
            {settings.social_links.facebook && (
              <a href={settings.social_links.facebook} target="_blank" rel="noopener noreferrer" style={{ color: '#fff', fontSize: 13, textDecoration: 'underline' }}>Facebook</a>
            )}
            {settings.social_links.instagram && (
              <a href={settings.social_links.instagram} target="_blank" rel="noopener noreferrer" style={{ color: '#fff', fontSize: 13, textDecoration: 'underline' }}>Instagram</a>
            )}
            {settings.social_links.x && (
              <a href={settings.social_links.x} target="_blank" rel="noopener noreferrer" style={{ color: '#fff', fontSize: 13, textDecoration: 'underline' }}>X / Twitter</a>
            )}
            {settings.social_links.youtube && (
              <a href={settings.social_links.youtube} target="_blank" rel="noopener noreferrer" style={{ color: '#fff', fontSize: 13, textDecoration: 'underline' }}>YouTube</a>
            )}
          </div>
        )}

        <button className="button button-gold" onClick={onDonate}>Support the project ↗</button>
      </div>
      <div className="footer-bottom">
        <span>{footerText}</span>
        <button onClick={() => window.scrollTo({ top: 0, behavior: 'smooth' })}>BACK TO TOP ↑</button>
      </div>
    </footer>
  );
}

export default Footer;
