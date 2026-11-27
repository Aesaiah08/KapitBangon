import { useCallback, useEffect, useState } from 'react';
import { resolveTeamPhoto, type TeamMember } from '../data/aboutContent';

type Props = {
  member: TeamMember | null;
  onClose: () => void;
};

export default function TeamMemberModal({ member, onClose }: Props) {
  const [closing, setClosing] = useState(false);

  const handleClose = useCallback(() => {
    if (closing) return;
    setClosing(true);
    window.setTimeout(() => {
      setClosing(false);
      onClose();
    }, 170);
  }, [closing, onClose]);

  useEffect(() => {
    if (!member) return;
    const prevOverflow = document.body.style.overflow;
    document.body.style.overflow = 'hidden';

    const onKeyDown = (e: KeyboardEvent) => {
      if (e.key === 'Escape') handleClose();
    };
    window.addEventListener('keydown', onKeyDown);

    return () => {
      document.body.style.overflow = prevOverflow;
      window.removeEventListener('keydown', onKeyDown);
    };
  }, [member, handleClose]);

  if (!member) return null;

  const imgSrc = resolveTeamPhoto(member.image);

  return (
    <div
      className={`modal-backdrop team-modal-backdrop${closing ? ' is-closing' : ''}`}
      role="presentation"
      onMouseDown={(e) => {
        if (e.target === e.currentTarget) handleClose();
      }}
    >
      <section
        className={`team-modal${closing ? ' is-closing' : ''}`}
        role="dialog"
        aria-modal="true"
        aria-labelledby="team-modal-name"
      >
        <button
          type="button"
          className="modal-close"
          onClick={handleClose}
          aria-label="Close member profile"
        >
          ×
        </button>

        <div className="team-modal-header">
          <div className="team-modal-photo">
            {imgSrc ? (
              <img src={imgSrc} alt={member.name} />
            ) : (
              <div className="team-photo-placeholder">{member.name.slice(0, 2).toUpperCase()}</div>
            )}
          </div>

          <div className="team-modal-intro">
            <div className="section-label">TEAM PROFILE</div>
            <h2 id="team-modal-name">{member.name}</h2>
            <p className="team-modal-role">{member.professional_title}</p>
            <p className="team-modal-bio">{member.introduction}</p>
          </div>
        </div>

        <div className="team-modal-body">
          <div className="team-modal-grid">
            <div className="team-modal-block">
              <h3>Professional Skills</h3>
              <div className="team-modal-pills">
                {member.skills.map((skill, idx) => (
                  <span key={idx} className="team-pill skill">
                    {skill}
                  </span>
                ))}
              </div>
            </div>

            <div className="team-modal-block">
              <h3>Technical Interests</h3>
              <div className="team-modal-pills">
                {member.technical_interests.map((interest, idx) => (
                  <span key={idx} className="team-pill interest">
                    {interest}
                  </span>
                ))}
              </div>
            </div>
          </div>

          <div className="team-modal-story-grid">
            <div className="team-modal-card">
              <h3>Contribution to KapItBangon</h3>
              <p>{member.contribution}</p>
            </div>

            <div className="team-modal-card alt">
              <h3>Professional Journey</h3>
              <p>{member.journey}</p>
            </div>
          </div>

          {member.tools.length > 0 && (
            <div className="team-modal-block">
              <h3>Relevant Technologies &amp; Tools</h3>
              <div className="team-modal-pills">
                {member.tools.map((tool, idx) => (
                  <span key={idx} className="team-pill tool">
                    {tool}
                  </span>
                ))}
              </div>
            </div>
          )}
        </div>
      </section>
    </div>
  );
}
