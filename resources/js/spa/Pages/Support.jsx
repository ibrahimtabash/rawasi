import { motion } from 'motion/react';
import Icon from '../components/Icon';
import NavLink from '../components/NavLink';
import PageHero from '../components/PageHero';
import CtaBand from '../components/CtaBand';
import { MediaFrame, Reveal, SplitTitle, Stagger, StaggerItem, Tilt } from '../components/motion';
import { useLocale, useT } from '../lib/i18n';

const options = [
    ['technical', 'flask', 'partnership'],
    ['partnership', 'handshake', 'partnership'],
    ['funding', 'chart', 'support'],
];

export default function Support() {
    const t = useT();
    const { routes } = useLocale();

    return (
        <>
            <PageHero
                image="/assets/images/Support/hero.png"
                eyebrow={t('support.hero.eyebrow')}
                crumb={t('marketing.header.support')}
                pageTitle={t('support.page_title')}
                title={`${t('support.hero.title_line_1')}<br>${t('support.hero.title_line_2')}`}
                description={t('support.hero.description')}
            />

            <section className="section">
                <div className="container split">
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow">{t('support.introduction.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('support.introduction.title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('support.introduction.paragraph')}</Reveal>
                        <Reveal as="p" delay={0.15}><strong>{t('support.introduction.list_intro')}</strong></Reveal>
                        <Stagger as="ul" className="number-list" gap={0.07}>
                            {[1, 2, 3, 4, 5, 6].map((item) => (
                                <StaggerItem as="li" key={item} whileHover={{ y: -3 }}>{t(`support.introduction.items.${item}`)}</StaggerItem>
                            ))}
                        </Stagger>
                    </div>
                    <MediaFrame src="/assets/images/Support/side.png" alt={t('support.introduction.image_alt')} crop={1.06} ratio="1" />
                </div>
            </section>

            <section className="section stone">
                <div className="container">
                    <div className="section-head center">
                        <Reveal as="span" className="eyebrow">{t('support.hero.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('marketing.footer.impact_title')} inView />
                    </div>
                    <Stagger className="card-grid cols-3" gap={0.12}>
                        {options.map(([type, icon, subject]) => (
                            <StaggerItem key={type} style={{ display: 'grid' }}>
                                <Tilt className={`card option-card${type === 'partnership' ? ' featured' : ''}`}>
                                    <motion.span className="card-icon" whileHover={{ rotate: -10, scale: 1.08 }}>
                                        <Icon name={icon} size={26} />
                                    </motion.span>
                                    <h3>{t(`support.options.${type}.title`)}</h3>
                                    <p>{t(`support.options.${type}.description`)}</p>
                                    <NavLink className="link-arrow" href={`${routes.contact}?subject=${subject}`}>
                                        {t(`support.options.${type}.link`)} <Icon name="arrow" size={18} flip />
                                    </NavLink>
                                </Tilt>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            <div style={{ paddingTop: 'clamp(64px, 7vw, 96px)' }}>
                <CtaBand
                    title={t('donate.title')}
                    text={t('donate.description')}
                    primary={t('home.hero_donate_button')}
                    primaryHref={routes.donate}
                    showDonate={false}
                />
            </div>
        </>
    );
}
