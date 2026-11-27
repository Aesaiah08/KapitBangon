import { Fragment, useState } from 'react';
import {
  HelpingHands,
  RebuildScene,
  LaptopTech,
} from '../components/Illustrations';
import TeamMemberModal from '../components/TeamMemberModal';
import {
  ABOUT_COPY,
  ABOUT_HIGHLIGHTS,
  TEAM_MEMBERS,
  resolveTeamPhoto,
  type TeamMember,
} from '../data/aboutContent';
import type { WebsiteSettings } from '../types/cms';

type PageProps = {
  navigate: (path: string, sectionId?: string) => void;
  settings?: WebsiteSettings | null;
};

function About({ navigate, settings }: PageProps) {
  const [selectedMember, setSelectedMember] = useState<TeamMember | null>(null);
  const orgName = settings?.organization_name || ABOUT_COPY.intro.name;

  return (
    <main>
      <section className="about wrap" id="about">
        <div className="section-label">{ABOUT_COPY.intro.label}</div>
        <div className="about-grid about-intro-grid">
          <div className="about-copy">
            <h2>
              {ABOUT_COPY.intro.greeting} <em>{orgName}</em>
            </h2>
            {ABOUT_COPY.intro.paragraphs.map((text, i) => (
              <p key={i}>{text}</p>
            ))}
            <button
              className="button button-red"
              onClick={() => navigate('/', 'ways')}
            >
              {ABOUT_COPY.intro.button} <span>↗</span>
            </button>
          </div>

          <ul className="about-highlights about-highlights-panel">
            {ABOUT_HIGHLIGHTS.map((item) => (
              <li key={item.id}>
                <span className="hl-icon">{item.icon}</span>
                <span>
                  <b>{item.title}</b>
                  <small>{item.text}</small>
                </span>
              </li>
            ))}
          </ul>
        </div>
      </section>

      <section className="team-section wrap" id="team">
        <div className="team-head">
          <div className="section-label centered">{ABOUT_COPY.team.label}</div>
          <h2>
            {ABOUT_COPY.team.title} <em>{ABOUT_COPY.team.accent}</em>
          </h2>
          <p className="team-subtitle">{ABOUT_COPY.team.subtitle}</p>
        </div>

        <div className="team-grid">
          {TEAM_MEMBERS.map((member) => {
            const imgSrc = resolveTeamPhoto(member.image);

            return (
              <button
                type="button"
                key={member.id}
                className="team-card"
                onClick={() => setSelectedMember(member)}
              >
                <div className="team-card-photo">
                  {imgSrc ? (
                    <img src={imgSrc} alt={member.name} />
                  ) : (
                    <div className="team-photo-placeholder">
                      {member.name.slice(0, 2).toUpperCase()}
                    </div>
                  )}
                </div>

                <div className="team-card-body">
                  <h3>{member.name}</h3>
                  <span className="team-card-role">{member.professional_title}</span>
                  <p className="team-card-intro">{member.introduction}</p>

                  <ul className="team-card-skills" aria-label="Skill highlights">
                    {member.skills.slice(0, 3).map((skill, idx) => (
                      <li key={idx}>{skill}</li>
                    ))}
                  </ul>

                  <span className="team-card-link">
                    View Profile <span>↗</span>
                  </span>
                </div>
              </button>
            );
          })}
        </div>

        <div className="about-art team-bayanihan">
          <HelpingHands />
          <p>{ABOUT_COPY.intro.quote}</p>
        </div>
      </section>

      <section className="about-story wrap" id="story">
        <div className="about-pillars-grid">
          <article className="pillar-card story-card">
            <div className="section-label">{ABOUT_COPY.story.label}</div>
            <h3>{ABOUT_COPY.story.title}</h3>
            <p>{ABOUT_COPY.story.text}</p>
          </article>

          <article className="pillar-card purpose-card">
            <div className="section-label">{ABOUT_COPY.purpose.label}</div>
            <h3>{ABOUT_COPY.purpose.title}</h3>
            <p>{ABOUT_COPY.purpose.text}</p>
          </article>
        </div>
      </section>

      <section className="values-section wrap" id="values">
        <div className="values-head">
          <div className="section-label centered">{ABOUT_COPY.values.label}</div>
          <h2>{ABOUT_COPY.values.title}</h2>
        </div>

        <div className="values-grid">
          {ABOUT_COPY.values.items.map((val) => (
            <article key={val.key} className={`value-card accent-${val.accent}`}>
              <span className="value-icon" aria-hidden="true">
                {val.icon}
              </span>
              <h3>{val.title}</h3>
              <p>{val.text}</p>
            </article>
          ))}
        </div>

        <article className="commitment-band">
          <div className="section-label light-label">{ABOUT_COPY.commitment.label}</div>
          <h3>{ABOUT_COPY.commitment.title}</h3>
          <p>{ABOUT_COPY.commitment.text}</p>
        </article>
      </section>

      <section className="project wrap">
        <div className="section-label">{ABOUT_COPY.project.label}</div>
        <div className="project-grid">
          <h2>
            {ABOUT_COPY.project.titleLines.map((line, idx) => (
              <Fragment key={idx}>
                {idx > 0 && <br />}
                {line}
              </Fragment>
            ))}
          </h2>
          <div>
            <h3>{ABOUT_COPY.project.heading}</h3>
            <p>{ABOUT_COPY.project.text}</p>
            <span className="signature">{ABOUT_COPY.project.signature}</span>
          </div>
        </div>
        <div className="project-art">
          <RebuildScene />
        </div>
      </section>

      <section className="tech wrap">
        <div className="section-label">{ABOUT_COPY.tech.label}</div>
        <div className="tech-grid">
          <h2>
            {ABOUT_COPY.tech.title}
            <br />
            <em>{ABOUT_COPY.tech.accent}</em>
          </h2>
          <div className="tech-tags">
            {ABOUT_COPY.tech.tags.map((tag) => (
              <span key={tag}>{tag}</span>
            ))}
          </div>
        </div>
        <div className="tech-art">
          <LaptopTech />
        </div>
      </section>

      <TeamMemberModal
        member={selectedMember}
        onClose={() => setSelectedMember(null)}
      />
    </main>
  );
}

export default About;
