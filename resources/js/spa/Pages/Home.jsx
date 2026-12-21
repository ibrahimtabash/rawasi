import { useEffect, useRef, useState } from 'react';
import { Head } from '@inertiajs/react';
import { AnimatePresence, motion, useScroll, useTransform } from 'motion/react';
import Icon from '../components/Icon';
import NavLink from '../components/NavLink';
import CtaBand from '../components/CtaBand';
import { Counter, ease, Magnetic, Marquee, MediaFrame, Reveal, SplitTitle, Stagger, StaggerItem, Tilt } from '../components/motion';
import { useLocale, useT } from '../lib/i18n';

const slides = ['rawasi-hero2.png', 'rawasi-hero.png', 'rawasi-hero1.jpeg', 'rawasi-hero3.jpeg', 'rawasi-hero4.jpeg', 'rawasi-hero6.jpeg'];
const uses = [
    ['block', 'use_block'],
    ['wall', 'use_non_load_bearing'],
    ['trowel', 'use_renovation'],
    ['stone', 'use_graves'],
    ['home', 'use_kitchens'],
    ['tent', 'use_tents'],
];
const SLIDE_MS = 6000;

function Hero() {
    const t = useT();
    const { routes } = useLocale();
    const ref = useRef(null);
    const [active, setActive] = useState(0);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start start', 'end start'] });
    const imageY = useTransform(scrollYProgress, [0, 1], ['0%', '25%']);
    const contentY = useTransform(scrollYProgress, [0, 1], ['0%', '35%']);
    const contentOpacity = useTransform(scrollYProgress, [0, 0.7], [1, 0]);

    useEffect(() => {
        const timer = setTimeout(() => setActive((index) => (index + 1) % slides.length), SLIDE_MS);
        return () => clearTimeout(timer);
    }, [active]);

    const fade = (delay) => ({
        initial: { opacity: 0, y: 26 },
        animate: { opacity: 1, y: 0 },
        transition: { duration: 1, ease, delay },
    });

    return (
        <section className="hero" ref={ref}>
            <motion.div className="hero-slider" style={{ y: imageY }}>
                <AnimatePresence initial={false}>
                    <motion.img
                        key={active}
                        className="hero-slide"
                        src={`/assets/images/${slides[active]}`}
                        alt=""
                        initial={{ opacity: 0, scale: 1.12 }}
                        animate={{ opacity: 1, scale: 1, transition: { opacity: { duration: 1.4 }, scale: { duration: 7, ease: 'linear' } } }}
                        exit={{ opacity: 0, transition: { duration: 1.4 } }}
                    />
                </AnimatePresence>
            </motion.div>

            <motion.div className="container hero-content" style={{ y: contentY, opacity: contentOpacity }}>
                <motion.span className="hero-badge" {...fade(0.6)}><i />{t('home.hero_eyebrow')}</motion.span>
                <SplitTitle html={t('home.hero_title')} delay={0.7} />
                <motion.p {...fade(1.2)}>{t('home.hero_description')}</motion.p>
                <motion.div className="actions" {...fade(1.4)}>
                    <Magnetic>
                        <NavLink className="btn btn-copper" href={routes.products}>
                            {t('home.hero_product_button')} <Icon name="arrow" size={18} flip />
                        </NavLink>
                    </Magnetic>
                    <NavLink className="btn btn-glass" href={routes.contact}>{t('home.hero_contact_button')}</NavLink>
                </motion.div>
            </motion.div>

            <motion.div className="hero-dots" role="tablist" aria-label={t('home.hero_image_alt')} {...fade(1.6)}>
                {slides.map((slide, index) => (
                    <button key={slide} type="button" aria-label={String(index + 1)} aria-selected={index === active} onClick={() => setActive(index)}>
                        {index === active && (
                            <motion.span key={`bar-${active}`} className="dot-fill" initial={{ scaleX: 0 }} animate={{ scaleX: 1 }} transition={{ duration: SLIDE_MS / 1000, ease: 'linear' }} />
                        )}
                    </button>
                ))}
            </motion.div>

            <motion.div className="scroll-cue" {...fade(1.8)} aria-hidden="true">
                <motion.span animate={{ y: [0, 10, 0] }} transition={{ duration: 1.8, repeat: Infinity, ease: 'easeInOut' }} />
            </motion.div>
        </section>
    );
}

export default function Home() {
    const t = useT();
    const { routes, isRtl } = useLocale();

    const stats = [
        ['leaf', 70, '%', 'home.stat_local_materials'],
        ['recycle', 61, 'M', 'home.stat_rubble'],
        ['coins', 66, '%', 'home.stat_cost_reduction'],
    ];

    return (
        <>
            <Head title={t('home.page_title')}>
                <meta name="description" content={t('home.meta_description')} />
            </Head>

            <Hero />

            {/* Stats */}
            <section className="stats-band" aria-label={t('home.hero_eyebrow')}>
                <div className="container">
                    <Stagger className="stats" delay={0.2}>
                        {stats.map(([icon, value, suffix, label]) => (
                            <StaggerItem as="article" className="stat" key={label}>
                                <span className="stat-icon"><Icon name={icon} size={26} /></span>
                                <div><Counter to={value} suffix={suffix} /><span>{t(label)}</span></div>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Product intro */}
            <section className="section">
                <div className="container split">
                    <MediaFrame src="/assets/images/mixture.png" alt={t('home.product_image_alt')} crop={1.14} />
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow">{t('home.product_eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('home.product_title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('home.product_description')}</Reveal>
                        <Stagger as="ul" className="check-list" delay={0.2}>
                            {[1, 2, 3].map((i) => (
                                <StaggerItem as="li" key={i}><Icon name="check" size={30} /> {t(`home.product_benefit_${i}`)}</StaggerItem>
                            ))}
                        </Stagger>
                        <Reveal className="actions" delay={0.3}>
                            <NavLink className="btn btn-dark" href={routes.products}>
                                {t('home.product_link')} <Icon name="arrow" size={18} flip />
                            </NavLink>
                        </Reveal>
                    </div>
                </div>
            </section>

            <Marquee rtl={isRtl} items={uses.map(([, key]) => t(`home.${key}`))} />

            {/* Uses */}
            <section className="section stone">
                <div className="container">
                    <div className="section-head split">
                        <div style={{ display: 'grid', gap: 18 }}>
                            <Reveal as="span" className="eyebrow">{t('home.uses_eyebrow')}</Reveal>
                            <SplitTitle as="h2" className="title" html={t('home.uses_title')} inView />
                        </div>
                        <Reveal as="p" delay={0.15}>{t('home.uses_description')}</Reveal>
                    </div>

                    <Stagger className="card-grid cols-3">
                        {uses.map(([icon, key], index) => (
                            <StaggerItem key={key} style={{ display: 'grid' }}>
                                <Tilt className="card">
                                    <span className="card-num">0{index + 1}</span>
                                    <span className="card-icon"><Icon name={icon} size={26} /></span>
                                    <h3>{t(`home.${key}`)}</h3>
                                    <span className={`tag${key === 'use_block' ? ' copper' : ''}`}>{t(`home.${key}_status`)}</span>
                                </Tilt>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* Under development */}
            <section className="section">
                <div className="container">
                    <div className="section-head center">
                        <Reveal as="span" className="eyebrow leaf">{t('home.development_eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('home.development_title')} inView />
                        <Reveal as="p" delay={0.1}>{t('home.development_description')}</Reveal>
                    </div>

                    <Stagger className="card-grid cols-2" gap={0.15}>
                        {[['cement.png', 'sulfate_cement'], ['white-cement.png', 'white_cement']].map(([image, key]) => (
                            <StaggerItem key={key} style={{ display: 'grid' }}>
                                <Tilt className="dev-card" max={4}>
                                    <figure>
                                        <img src={`/assets/images/${image}`} alt={t(`home.${key}_title`)} loading="lazy" />
                                        <span className="tag dark"><Icon name="flask" size={15} /> {t('home.under_development')}</span>
                                    </figure>
                                    <div>
                                        <h3>{t(`home.${key}_title`)}</h3>
                                        <p>{t(`home.${key}_description`)}</p>
                                    </div>
                                </Tilt>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            <CtaBand title={t('home.impact_title')} text={t('home.impact_description')} primary={t('home.impact_button')} primaryHref={routes.about} />
        </>
    );
}
