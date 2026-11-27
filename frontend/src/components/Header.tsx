import { useState } from 'react';
import type { CmsPage, WebsiteSettings } from '../types/cms';

type HeaderProps = {
  route: string;
  navigate: (path: string, sectionId?: string) => void;
  onDonate: () => void;
  settings?: WebsiteSettings | null;
  pages?: CmsPage[];
};

function Header({ route, navigate, onDonate, settings, pages = [] }: HeaderProps) {
  const [menuOpen, setMenuOpen] = useState(false);
  const [pagesOpen, setPagesOpen] = useState(false);

  const go = (path: string, sectionId?: string) => {
    navigate(path, sectionId);
    setMenuOpen(false);
    setPagesOpen(false);
  };

  const orgName = settings?.organization_name || 'KapItBangon';

  return (
    <header className="site-header wrap">
      <a className="brand" href="#/" onClick={(e) => { e.preventDefault(); go('/'); }}>
        {settings?.logo_url ? (
          <img src={settings.logo_url} alt={orgName} style={{ height: 34, objectFit: 'contain' }} />
        ) : (
          <span className="brand-symbol">✿</span>
        )}
        <span>{orgName}</span>
      </a>
      <button className="mobile-menu" onClick={() => setMenuOpen(!menuOpen)} aria-label="Toggle navigation">
        {menuOpen ? '×' : '☰'}
      </button>
      <nav className={menuOpen ? 'nav nav-open' : 'nav'}>
        <button className={route === '/' ? 'active' : undefined} onClick={() => go('/')}>Home</button>
        <button className={route === '/about' ? 'active' : undefined} onClick={() => go('/about')}>About Us</button>
        <button className={route.startsWith('/news') ? 'active' : undefined} onClick={() => go('/news')}>News</button>
        <button className={route.startsWith('/events') ? 'active' : undefined} onClick={() => go('/events')}>Events</button>
        <button className={route === '/programs' ? 'active' : undefined} onClick={() => go('/programs')}>Programs</button>
        <button className={route === '/gallery' ? 'active' : undefined} onClick={() => go('/gallery')}>Gallery</button>
        {pages.length > 0 && (
          <div className="nav-dropdown-wrap">
            <button
              type="button"
              className={route.startsWith('/pages/') ? 'active' : undefined}
              onClick={() => setPagesOpen((prev) => !prev)}
            >
              Pages ▾
            </button>
            {pagesOpen && (
              <div className="nav-dropdown">
                {pages.map((p) => (
                  <button
                    key={p.id}
                    type="button"
                    className={route === `/pages/${p.slug}` ? 'active' : undefined}
                    onClick={() => go(`/pages/${p.slug}`)}
                  >
                    {p.title}
                  </button>
                ))}
              </div>
            )}
          </div>
        )}
        <button onClick={() => go('/', 'contact')}>Contact</button>
      </nav>
      <div style={{ display: 'flex', gap: 10, alignItems: 'center' }}>
        <button className="button button-red header-donate" onClick={onDonate}>Donate <span>↗</span></button>
      </div>
    </header>
  );
}

export default Header;
