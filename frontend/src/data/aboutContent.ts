import aesaiahImg from '../assets/Aesaiah.jpg';
import owenImg from '../assets/Owen.jpg';
import haroldImg from '../assets/Harold.jpg';
import karahImg from '../assets/karah.jpg';
import aceImg from '../assets/Ace.jpg';
import trizhaImg from '../assets/Trizha.jpg';

export type TeamMember = {
  id: string;
  name: string;
  slug: string;
  image: string;
  professional_title: string;
  introduction: string;
  skills: string[];
  technical_interests: string[];
  contribution: string;
  journey: string;
  tools: string[];
};

export type Highlight = {
  id: string;
  icon: string;
  title: string;
  text: string;
};

export const TEAM_ASSET_MAP: Record<string, string> = {
  'Aesaiah.jpg': aesaiahImg,
  'Owen.jpg': owenImg,
  'Harold.jpg': haroldImg,
  'karah.jpg': karahImg,
  'Ace.jpg': aceImg,
  'Trizha.jpg': trizhaImg,
};

export function resolveTeamPhoto(image?: string | null): string {
  const filename = (image ?? '').trim().split('/').pop() ?? '';
  return TEAM_ASSET_MAP[filename] ?? '';
}

export const ABOUT_COPY = {
  intro: {
    label: 'ABOUT US',
    greeting: 'The People Behind',
    name: 'KapItBangon',
    paragraphs: [
      'Behind every meaningful initiative is a team driven by purpose, creativity, and the desire to make a difference. We are a group of IT students who believe that technology can become a powerful tool for helping communities recover, rebuild, and rise together.',
      'We established KapItBangon out of a shared advocacy for disaster recovery and community empowerment—recognizing how accessible digital tools can connect willing helpers with families who need timely support.',
      'Each member brings unique strengths across web development, database design, UI/UX, networking, quality assurance, and community advocacy so that our combined IT skills serve a meaningful purpose.',
    ],
    button: 'Explore Our Mission',
    quote: '“Bayanihan” — the Filipino spirit of neighbors lifting each other up.',
  },
  team: {
    label: 'OUR SIX MEMBERS',
    title: 'Meet the IT Students',
    accent: 'Behind KapItBangon.',
    subtitle:
      'Select any team member card to view their full profile, technical interests, and personal contribution to the initiative.',
  },
  story: {
    label: 'OUR STORY',
    title: 'How KapItBangon started.',
    text: 'KapItBangon began when six IT students asked how our academic skills could respond to the real challenges Filipino families face after typhoons and floods. What started as a classroom concept grew into a collaborative platform dedicated to solidarity, transparency, and practical community care.',
  },
  purpose: {
    label: 'OUR PURPOSE',
    title: 'Standing with communities in recovery.',
    text: 'Our purpose is to strengthen disaster recovery and community support by giving volunteers, donors, and supporters a clear, welcoming place to connect. We believe meaningful help becomes more effective when information and ways to participate are easy to reach.',
  },
  values: {
    label: 'OUR CORE VALUES',
    title: 'Five values that guide our work.',
    items: [
      {
        key: 'unity',
        title: 'Unity',
        icon: '🤝',
        accent: 'gold',
        text: 'Standing together as one community so no family faces disaster recovery alone.',
      },
      {
        key: 'compassion',
        title: 'Compassion',
        icon: '♡',
        accent: 'rose',
        text: 'Leading with empathy, respect, and genuine care for every person affected.',
      },
      {
        key: 'resilience',
        title: 'Resilience',
        icon: '✦',
        accent: 'teal',
        text: 'Supporting long-term recovery that helps neighborhoods bounce back stronger.',
      },
      {
        key: 'innovation',
        title: 'Innovation',
        icon: '⌘',
        accent: 'gold',
        text: 'Applying thoughtful web technologies to make community help faster and clearer.',
      },
      {
        key: 'collaboration',
        title: 'Collaboration',
        icon: '⌁',
        accent: 'navy',
        text: 'Combining diverse skills, volunteers, and partners toward shared impact.',
      },
    ],
  },
  commitment: {
    label: 'OUR COMMITMENT',
    title: 'Using technology for Filipino communities.',
    text: 'As student builders, we commit to creating dependable, human-centered software that serves Filipino communities with integrity. We will keep listening, learning, and refining KapItBangon so technology stays anchored in real human need.',
  },
  project: {
    label: 'THE PROJECT',
    titleLines: ['Turning care', 'into action.'],
    heading:
      'We created KapItBangon as a student-led initiative inspired by the resilience and generosity of Filipino communities.',
    text: 'This website introduces our mission, highlights our six-member IT student team, shares news, events, and programs from our CMS, and provides a simple way for visitors to support the cause. The payment flow is powered by Stripe in test mode until configured with live account keys.',
    signature: 'The KapItBangon Team',
  },
  tech: {
    label: 'TOOLS & TECHNOLOGIES',
    title: 'Curiosity, meet',
    accent: 'code.',
    tags: ['Java', 'C#', 'Python', 'HTML', 'CSS', 'JavaScript', 'React', 'Laravel', 'MySQL'],
  },
};

export const ABOUT_HIGHLIGHTS: Highlight[] = [
  {
    id: 'hl-1',
    icon: '✦',
    title: 'Creative Thinker',
    text: 'Enjoys designing and developing meaningful digital experiences.',
  },
  {
    id: 'hl-2',
    icon: '⌘',
    title: 'Problem Solver',
    text: 'Uses logical thinking to understand and solve challenges.',
  },
  {
    id: 'hl-3',
    icon: '♡',
    title: 'Community Advocate',
    text: 'Believes in using technology to support and empower communities.',
  },
];

export const TEAM_MEMBERS: TeamMember[] = [
  {
    id: 'tm-1',
    name: 'Aesaiah Marion Datu',
    slug: 'aesaiah-marion-datu',
    image: 'Aesaiah.jpg',
    professional_title: 'Lead Web Developer & Project Initiator',
    introduction:
      'Bachelor of Science in Information Technology student focused on full-stack web development and building community-centered digital platforms.',
    skills: ['Creative Thinker', 'Full-Stack Web Development', 'UI Implementation'],
    technical_interests: [
      'React & TypeScript',
      'REST API Architecture',
      'Accessible Web Design',
      'Database Modeling',
    ],
    contribution:
      'Initiated the KapItBangon concept, architected the core React frontend and Laravel CMS integration, and coordinated feature delivery across the team.',
    journey:
      'Started exploring HTML, CSS, and JavaScript out of curiosity about how websites solve everyday problems, and grew into building full-stack student projects focused on social impact.',
    tools: ['React', 'TypeScript', 'Laravel', 'MySQL', 'Vite'],
  },
  {
    id: 'tm-2',
    name: 'Myke Owen Cervantes',
    slug: 'myke-owen-cervantes',
    image: 'Owen.jpg',
    professional_title: 'Backend & Database Developer',
    introduction:
      'BSIT student passionate about structured backend logic, reliable data workflows, and keeping community information accurate and secure.',
    skills: ['Problem Solver', 'Database Design', 'API Integration'],
    technical_interests: [
      'PHP & Laravel',
      'Relational Databases',
      'Authentication & Security',
      'Server-Side Validation',
    ],
    contribution:
      'Helped design the relational database structure, content workflows, and server-side validation rules that keep KapItBangon data organized.',
    journey:
      'Developed a strong interest in how systems store and protect data during coursework in database management and object-oriented programming.',
    tools: ['PHP', 'Laravel', 'MySQL', 'SQL', 'REST APIs'],
  },
  {
    id: 'tm-3',
    name: 'John Harold Mejia',
    slug: 'john-harold-mejia',
    image: 'Harold.jpg',
    professional_title: 'UI/UX & Frontend Collaborator',
    introduction:
      'BSIT student who enjoys translating community stories into clear, welcoming layouts and responsive interfaces.',
    skills: ['Creative Thinker', 'Responsive Layout Design', 'Component Styling'],
    technical_interests: [
      'Frontend Engineering',
      'Design Systems',
      'Mobile Responsiveness',
      'User Experience',
    ],
    contribution:
      'Contributed to the layout polish, mobile responsiveness, and interactive card and modal experiences across the Home and About Us pages.',
    journey:
      'Found a natural fit in frontend design while collaborating on academic web projects, focusing on clarity and visual warmth for everyday users.',
    tools: ['HTML', 'CSS', 'React', 'JavaScript', 'Figma'],
  },
  {
    id: 'tm-4',
    name: 'Karah Nicole Pabustan',
    slug: 'karah-nicole-pabustan',
    image: 'karah.jpg',
    professional_title: 'Community Advocacy & Content Coordinator',
    introduction:
      'BSIT student dedicated to shaping empathetic messaging and making sure technology remains approachable for communities in need.',
    skills: ['Community Advocate', 'Content Strategy', 'User Research'],
    technical_interests: [
      'Human-Centered Design',
      'Digital Advocacy',
      'Information Architecture',
      'Web Accessibility',
    ],
    contribution:
      'Crafted the community-centered storytelling, mission and vision framing, and content guidelines that keep KapItBangon grounded in bayanihan.',
    journey:
      'Combined an interest in information technology with community engagement, exploring how thoughtful communication strengthens digital platforms.',
    tools: ['CMS Workflows', 'Documentation', 'Accessibility Testing', 'HTML/CSS'],
  },
  {
    id: 'tm-5',
    name: 'Achilles Charlemagne Carin',
    slug: 'achilles-charlemagne-carin',
    image: 'Ace.jpg',
    professional_title: 'Systems & Networking Specialist',
    introduction:
      'BSIT student interested in how reliable networks, APIs, and system infrastructure keep web services responsive when people need them most.',
    skills: ['Problem Solver', 'Networking Fundamentals', 'Systems Troubleshooting'],
    technical_interests: [
      'Computer Networking',
      'API Performance',
      'Local Hosting & Proxies',
      'Security Hardening',
    ],
    contribution:
      'Supported local environment configuration, proxy routing between services, and security checks including rate limiting and endpoint verification.',
    journey:
      'Became fascinated by how packets, servers, and web applications connect together, applying systematic troubleshooting to every team build.',
    tools: ['Vite Proxy', 'HTTP/REST', 'Python', 'SQL', 'Networking Tools'],
  },
  {
    id: 'tm-6',
    name: 'Trizha Vanz Ponce',
    slug: 'trizha-vanz-ponce',
    image: 'Trizha.jpg',
    professional_title: 'Quality Assurance & Frontend Tester',
    introduction:
      'BSIT student committed to thorough testing, clean edge-case handling, and ensuring every visitor flow works smoothly across devices.',
    skills: ['Community Advocate', 'Quality Assurance', 'Detail-Oriented Testing'],
    technical_interests: [
      'Software Testing',
      'Form Validation',
      'Cross-Browser Compatibility',
      'CMS Administration',
    ],
    contribution:
      'Verified form validations, admin moderation workflows, and responsive behavior across desktop, tablet, and mobile viewports.',
    journey:
      'Learned the value of careful testing while debugging group projects, turning attention to detail into a strength for delivering dependable applications.',
    tools: ['TypeScript', 'Browser DevTools', 'Laravel Testing', 'Git'],
  },
];
