import { useEffect, useState } from 'react';
import portrait from '../assets/kapit.jpg';
import ContactSection from '../components/ContactSection';
import {
  SunriseCommunity,
  WayIllustration,
  SkylineBand,
} from '../components/Illustrations';
import { cmsService } from '../services/cmsService';
import type { NewsArticle, CmsEvent, CmsProgram, WebsiteSettings } from '../types/cms';

type PageProps = {
  navigate: (path: string, sectionId?: string) => void;
  onDonate: () => void;
  settings?: WebsiteSettings | null;
};

function Home({ navigate, onDonate, settings }: PageProps) {
  const [latestNews, setLatestNews] = useState<NewsArticle[]>([]);
  const [upcomingEvents, setUpcomingEvents] = useState<CmsEvent[]>([]);
  const [activePrograms, setActivePrograms] = useState<CmsProgram[]>([]);

  useEffect(() => {
    cmsService.getNews(1, '').then((res) => setLatestNews(res.data.slice(0, 3))).catch(() => {});
    cmsService.getEvents('upcoming', '', 1).then((res) => setUpcomingEvents(res.data.slice(0, 2))).catch(() => {});
    cmsService.getPrograms('active', '', 1).then((res) => setActivePrograms(res.data.slice(0, 3))).catch(() => {});
  }, []);

  const orgName = settings?.organization_name || 'KapItBangon';

  return (
    <main>
      <section className="hero wrap">
        <div className="hero-copy">
          <div className="eyebrow">
            <span className="eyebrow-dot" /> PEOPLE FIRST. ALWAYS.
          </div>
          <h1>
            Hold On.
            <br />
            <em>Rise Together.</em>
          </h1>
          <p>
            When disaster strikes, no one should have to face the aftermath
            alone. {orgName} brings people together to help Filipino
            communities recover, rebuild, and find hope again.
          </p>
          <div className="hero-buttons">
            <button
              className="button button-red"
              onClick={() => navigate('/about')}
            >
              Meet our team <span>↗</span>
            </button>
            <button className="plain-link" onClick={onDonate}>
              Support the mission <span>→</span>
            </button>
          </div>
          <div className="hero-foot">
            <span className="mini-flower">✿</span>
            <span>
              <b>{orgName}</b>
              <small>A community built on care and action</small>
            </span>
          </div>
        </div>
        <div className="hero-photo-wrap">
          <div className="hero-art">
            <SunriseCommunity />
          </div>
          <div className="hero-sun">✳</div>
          <div className="hero-photo">
            <img src={portrait} alt="Aesaiah Marion Datu" />
          </div>
          <div className="photo-note">
            <span>✦</span>
            <div>
              <b>Care in action.</b>
              <small>Hold on. Rise together.</small>
            </div>
          </div>
          <span className="hero-side-note">KAPIT • BAYANIHAN • PAG-ASA</span>
        </div>
      </section>

      <div className="marquee">
        <span>COMMUNITY</span>
        <b>✳</b>
        <span>COMPASSION</span>
        <b>✳</b>
        <span>RESILIENCE</span>
        <b>✳</b>
        <span>HOPE</span>
        <b>✳</b>
        <span>BAYANIHAN</span>
      </div>

      <section className="ways wrap" id="ways">
        <div className="section-label centered">WHAT WE BELIEVE IN</div>
        <h2>Three ways we show up.</h2>
        <div className="ways-grid">
          <article className="way-card">
            <WayIllustration kind="dev" />
            <span className="way-icon blue">⌘</span>
            <h3>Developer</h3>
            <p>
              Building thoughtful digital experiences that help people connect
              and find solutions.
            </p>
          </article>
          <article className="way-card">
            <WayIllustration kind="net" />
            <span className="way-icon gold">⌁</span>
            <h3>Networking</h3>
            <p>
              Creating connections, sharing knowledge, and making useful things
              work together.
            </p>
          </article>
          <article className="way-card">
            <WayIllustration kind="care" />
            <span className="way-icon rose">♡</span>
            <h3>Community Advocate</h3>
            <p>
              Using technology to make community support easier to discover and
              access.
            </p>
          </article>
        </div>
      </section>

      {/* Dynamic Active Programs */}
      {activePrograms.length > 0 && (
        <section className="wrap" style={{ padding: '60px 0 20px' }}>
          <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'baseline', marginBottom: 24 }}>
            <div>
              <div className="section-label">COMMUNITY ACTION</div>
              <h2 style={{ fontFamily: 'DM Serif Display', fontSize: 36, color: 'var(--navy)', margin: '6px 0 0' }}>
                Featured <em>Programs</em>
              </h2>
            </div>
            <button className="plain-link" onClick={() => navigate('/programs')}>
              View all programs <span>→</span>
            </button>
          </div>

          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: 24 }}>
            {activePrograms.map((pr) => (
              <div key={pr.id} style={{ background: '#fff', border: '1px solid var(--line)', borderRadius: 8, padding: 24 }}>
                <span className="badge badge-green" style={{ marginBottom: 10 }}>{pr.program_status}</span>
                <h3 style={{ fontSize: 18, color: 'var(--navy)', marginBottom: 8 }}>{pr.title}</h3>
                <div style={{ fontSize: 13, color: 'var(--muted)', lineHeight: 1.6, marginBottom: 14 }} dangerouslySetInnerHTML={{ __html: pr.description.slice(0, 160) + (pr.description.length > 160 ? '...' : '') }} />
                <button className="plain-link" onClick={() => navigate('/programs')} style={{ padding: 0 }}>
                  Learn more <span>→</span>
                </button>
              </div>
            ))}
          </div>
        </section>
      )}

      {/* Dynamic Latest News */}
      {latestNews.length > 0 && (
        <section className="wrap" style={{ padding: '50px 0 20px' }}>
          <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'baseline', marginBottom: 24 }}>
            <div>
              <div className="section-label">ON THE GROUND</div>
              <h2 style={{ fontFamily: 'DM Serif Display', fontSize: 36, color: 'var(--navy)', margin: '6px 0 0' }}>
                Latest <em>News & Updates</em>
              </h2>
            </div>
            <button className="plain-link" onClick={() => navigate('/news')}>
              All announcements <span>→</span>
            </button>
          </div>

          <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(300px, 1fr))', gap: 24 }}>
            {latestNews.map((n) => (
              <div
                key={n.id}
                onClick={() => navigate(`/news/${n.slug}`)}
                style={{ background: '#fff', border: '1px solid var(--line)', borderRadius: 8, padding: 22, cursor: 'pointer', transition: 'transform .2s' }}
              >
                <div style={{ fontSize: 11, fontWeight: 700, color: 'var(--red)', letterSpacing: 1, marginBottom: 6 }}>
                  {n.published_at ? new Date(n.published_at).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' }) : 'UPDATE'}
                </div>
                <h3 style={{ fontSize: 18, color: 'var(--navy)', lineHeight: 1.3, marginBottom: 8 }}>{n.title}</h3>
                <p style={{ fontSize: 13, color: 'var(--muted)', lineHeight: 1.6 }}>{n.description || ''}</p>
                <span className="plain-link" style={{ padding: 0, marginTop: 12, display: 'inline-block' }}>Read update <span>→</span></span>
              </div>
            ))}
          </div>
        </section>
      )}

      {/* Dynamic Upcoming Events */}
      {upcomingEvents.length > 0 && (
        <section className="wrap" style={{ padding: '40px 0 60px' }}>
          <div style={{ background: '#fffcf5', border: '2px dashed var(--line)', borderRadius: 12, padding: '36px 32px' }}>
            <div style={{ display: 'flex', justifyContent: 'space-between', alignItems: 'baseline', marginBottom: 20 }}>
              <div>
                <div className="section-label">MARK YOUR CALENDAR</div>
                <h2 style={{ fontFamily: 'DM Serif Display', fontSize: 30, color: 'var(--navy)', margin: '4px 0 0' }}>
                  Upcoming <em>Community Events</em>
                </h2>
              </div>
              <button className="plain-link" onClick={() => navigate('/events')}>
                All events <span>→</span>
              </button>
            </div>

            <div style={{ display: 'grid', gridTemplateColumns: 'repeat(auto-fit, minmax(280px, 1fr))', gap: 20 }}>
              {upcomingEvents.map((ev) => (
                <div key={ev.id} style={{ background: '#fff', border: '1px solid var(--line)', borderRadius: 8, padding: 20 }}>
                  <div style={{ fontSize: 11, fontWeight: 800, color: 'var(--red)', letterSpacing: 1, marginBottom: 4 }}>
                    {new Date(ev.event_date).toLocaleDateString('en-US', { month: 'short', day: 'numeric', year: 'numeric' })}
                  </div>
                  <h4 style={{ fontSize: 16, color: 'var(--navy)', marginBottom: 6 }}>{ev.title}</h4>
                  <div style={{ fontSize: 12, color: 'var(--muted)' }}>📍 {ev.location}</div>
                </div>
              ))}
            </div>
          </div>
        </section>
      )}

      <ContactSection settings={settings} />

      <section className="give-band">
        <SkylineBand />
        <div className="give-inner">
          <div className="section-label light-label">
            LET'S BUILD SOMETHING GOOD
          </div>
          <h2>
            Good things grow
            <br />
            when we build them together.
          </h2>
          <p>
            Your contribution helps this community-centered initiative move from
            an idea into action.
          </p>
          <button className="button button-gold" onClick={onDonate}>
            Give today <span>↗</span>
          </button>
        </div>
      </section>
    </main>
  );
}

export default Home;
