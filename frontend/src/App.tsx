import { useCallback, useEffect, useState } from 'react';
import Header from './components/Header';
import Footer from './components/Footer';
import DonateModal from './components/DonateModal';
import Home from './pages/Home';
import About from './pages/About';
import NewsPage from './pages/NewsPage';
import EventsPage from './pages/EventsPage';
import ProgramsPage from './pages/ProgramsPage';
import GalleryPage from './pages/GalleryPage';
import DynamicPage from './pages/DynamicPage';
import { cmsService } from './services/cmsService';
import type { CmsPage, WebsiteSettings } from './types/cms';

const parseHash = () => {
  const hash = window.location.hash.replace(/^#/, '') || '/';
  return hash;
};

function App() {
  const [route, setRoute] = useState(parseHash);
  const [donateOpen, setDonateOpen] = useState(false);
  const [settings, setSettings] = useState<WebsiteSettings | null>(null);
  const [pages, setPages] = useState<CmsPage[]>([]);

  useEffect(() => {
    cmsService.getSettings()
      .then(setSettings)
      .catch((err) => console.warn('Could not load CMS settings, using defaults:', err));
    cmsService.getPages(1, '')
      .then((res) => setPages(res.data))
      .catch(() => {});
  }, []);

  useEffect(() => {
    const onHashChange = () => setRoute(parseHash());
    window.addEventListener('hashchange', onHashChange);
    return () => window.removeEventListener('hashchange', onHashChange);
  }, []);

  const navigate = useCallback((path: string, sectionId?: string) => {
    const scroll = () => {
      if (sectionId) {
        document.getElementById(sectionId)?.scrollIntoView({ behavior: 'smooth' });
      } else {
        window.scrollTo({ top: 0, behavior: 'smooth' });
      }
    };

    if (parseHash() === path) {
      scroll();
      return;
    }

    window.location.hash = path;
    setRoute(path);
    setTimeout(scroll, 50);
  }, []);

  const openDonate = () => setDonateOpen(true);

  // Router dispatcher
  const renderContent = () => {
    if (route === '/' || route === '') {
      return <Home navigate={navigate} onDonate={openDonate} settings={settings} />;
    }
    if (route === '/about') {
      return <About navigate={navigate} settings={settings} />;
    }
    if (route === '/news') {
      return <NewsPage navigate={navigate} />;
    }
    if (route.startsWith('/news/')) {
      const slug = route.replace('/news/', '');
      return <NewsPage navigate={navigate} selectedSlug={slug} />;
    }
    if (route === '/events') {
      return <EventsPage navigate={navigate} />;
    }
    if (route.startsWith('/events/')) {
      const id = Number(route.replace('/events/', ''));
      return <EventsPage navigate={navigate} selectedId={id} />;
    }
    if (route === '/programs') {
      return <ProgramsPage />;
    }
    if (route === '/gallery') {
      return <GalleryPage />;
    }
    if (route.startsWith('/pages/')) {
      const slug = route.replace('/pages/', '');
      return <DynamicPage slug={slug} navigate={navigate} />;
    }

    // Default to Home
    return <Home navigate={navigate} onDonate={openDonate} settings={settings} />;
  };

  return (
    <div className="page">
      <Header route={route} navigate={navigate} onDonate={openDonate} settings={settings} pages={pages} />
      {renderContent()}
      <Footer navigate={navigate} onDonate={openDonate} settings={settings} pages={pages} />
      <DonateModal open={donateOpen} onClose={() => setDonateOpen(false)} />
    </div>
  );
}

export default App;
