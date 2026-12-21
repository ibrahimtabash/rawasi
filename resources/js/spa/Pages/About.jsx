import { useRef } from 'react';
import { motion, useScroll, useTransform } from 'motion/react';
import Icon from '../components/Icon';
import PageHero from '../components/PageHero';
import CtaBand from '../components/CtaBand';
import { ease, MediaFrame, Reveal, SplitTitle, Stagger, StaggerItem } from '../components/motion';
import { useLocale, useT } from '../lib/i18n';

const values = { sustainability: 'recycle', local: 'pin', quality: 'shield', dignity: 'users' };
const journey = { research: 'flask', prototype: 'mix', field: 'chart', expansion: 'sparkle' };

function Timeline() {
    const t = useT();
    const { isRtl } = useLocale();
    const ref = useRef(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start 85%', 'end 55%'] });
    const scaleX = useTransform(scrollYProgress, [0, 1], [0, 1]);

    return (
        <div className="timeline" ref={ref}>
            <motion.span className="timeline-line" style={{ scaleX, originX: isRtl ? 1 : 0 }} />
            {Object.entries(journey).map(([step, icon], index) => (
                <Reveal as="article" key={step} delay={index * 0.15}>
                    <motion.span
                        className="dot"
                        initial={{ scale: 0, rotate: -90 }}
                        whileInView={{ scale: 1, rotate: 0 }}
                        viewport={{ once: true }}
                        transition={{ type: 'spring', stiffness: 260, damping: 18, delay: 0.2 + index * 0.15 }}
                    >
                        <Icon name={icon} size={20} />
                    </motion.span>
                    <b>{t(`about.journey.${step}.year`)}</b>
                    <h3>{t(`about.journey.${step}.title`)}</h3>
                    <p>{t(`about.journey.${step}.description`)}</p>
                </Reveal>
            ))}
        </div>
    );
}

export default function About() {
    const t = useT();
    const members = t('about.team_members.members');

    return (
        <>
            <PageHero
                image="/assets/images/About_Us/about_bg.png"
                eyebrow={t('about.hero.eyebrow')}
                crumb={t('marketing.header.about')}
                pageTitle={t('about.page_title')}
                title={`${t('about.hero.title_line_1')}<br>${t('about.hero.title_line_2')}`}
                description={t('about.hero.description')}
            />

            {/* Story */}
            <section className="section">
                <div className="container story-grid">
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow">{t('about.story.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('about.story.title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('about.story.paragraph_1')}</Reveal>
                        <Reveal as="p" delay={0.15}>{t('about.story.paragraph_2')}</Reveal>
                        <motion.figure
                            className="quote-card"
                            initial={{ opacity: 0, y: 40 }}
                            whileInView={{ opacity: 1, y: 0 }}
                            viewport={{ once: true, margin: '0px 0px -60px 0px' }}
                            transition={{ duration: 1, ease, delay: 0.2 }}
                        >
                            <Icon name="quote" size={34} />
                            <blockquote>{t('about.story.quote')}</blockquote>
                            <figcaption><cite>— {t('about.story.quote_author')}</cite></figcaption>
                        </motion.figure>
                    </div>
                    <MediaFrame src="/assets/images/About_Us/story.png" alt={t('about.story.title')} />
                </div>
            </section>

            {/* Team */}
            <section className="section stone">
                <div className="container">
                    <div className="section-head center">
                        <Reveal as="span" className="eyebrow">{t('about.team_members.intro_title')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('about.team_members.title')} inView />
                    </div>
                    <Stagger className="team-grid" gap={0.1}>
                        {Array.isArray(members) && members.map((member) => (
                            <StaggerItem as="article" className="member" tabIndex={0} key={member.name} whileHover={{ y: -8 }} transition={{ type: 'spring', stiffness: 300, damping: 22 }}>
                                <img src={`/assets/images/About_Us/${member.image}`} alt={t('about.team_members.member_alt', { name: member.name })} loading="lazy" />
                                <div className="member-body">
                                    <h3>{member.name}</h3>
                                    <strong>{member.role}</strong>
                                    <p>{member.description}</p>
                                </div>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Approach */}
            <section className="section">
                <div className="container split wide-media">
                    <MediaFrame src="/assets/images/About_Us/team.jpeg" alt={t('about.team.title')} ratio="4 / 3" />
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow leaf">{t('about.team.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('about.team.title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('about.team.paragraph_1')}</Reveal>
                        <Reveal as="p" delay={0.15}>{t('about.team.paragraph_2')}</Reveal>
                        <Reveal as="p" delay={0.2}>{t('about.team.paragraph_3')}</Reveal>
                    </div>
                </div>
            </section>

            {/* Values */}
            <section className="section dark">
                <div className="container">
                    <div className="section-head">
                        <Reveal as="span" className="eyebrow light">{t('about.values.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('about.values.title')} inView />
                    </div>
                    <Stagger className="values-grid" gap={0.12}>
                        {Object.entries(values).map(([value, icon]) => (
                            <StaggerItem as="article" className="value" key={value}>
                                <motion.span className="card-icon" whileHover={{ rotate: 12, scale: 1.1 }}>
                                    <Icon name={icon} size={24} />
                                </motion.span>
                                <h3>{t(`about.values.${value}.title`)}</h3>
                                <p>{t(`about.values.${value}.description`)}</p>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Journey */}
            <section className="section">
                <div className="container">
                    <div className="section-head">
                        <Reveal as="span" className="eyebrow leaf">{t('about.journey.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('about.journey.title')} inView />
                    </div>
                    <Timeline />
                </div>
            </section>

            <CtaBand />
        </>
    );
}
