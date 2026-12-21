import { useEffect, useState } from 'react';
import { usePage } from '@inertiajs/react';
import { AnimatePresence, motion, useMotionValueEvent, useScroll } from 'motion/react';
import Icon from './Icon';
import NavLink from './NavLink';
import { ease, Magnetic } from './motion';
import { pathOf, useLocale, useT } from '../lib/i18n';

const links = ['home', 'about', 'products', 'support', 'contact'];

export default function Header() {
    const t = useT();
    const { url } = usePage();
    const { routes, switchLocale, isRtl } = useLocale();
    const origin = isRtl ? '8% 4%' : '92% 4%';
    const { scrollY } = useScroll();
    const [scrolled, setScrolled] = useState(false);
    const [hidden, setHidden] = useState(false);
    const [open, setOpen] = useState(false);
    const current = pathOf(url);

    useMotionValueEvent(scrollY, 'change', (latest) => {
        const previous = scrollY.getPrevious() ?? 0;
        setScrolled(latest > 24);
        setHidden(latest > 320 && latest > previous && !open);
    });

    useEffect(() => setOpen(false), [url]);

    useEffect(() => {
        document.body.classList.toggle('menu-open', open);
        const onKey = (event) => event.key === 'Escape' && setOpen(false);
        window.addEventListener('keydown', onKey);
        return () => window.removeEventListener('keydown', onKey);
    }, [open]);

    const isActive = (name) => pathOf(routes[name]) === current;

    return (
        <>
            <motion.header
                className={`site-header${scrolled ? ' is-scrolled' : ''}${open ? ' menu-active' : ''}`}
                animate={{ y: hidden ? '-110%' : '0%' }}
                transition={{ duration: 0.45, ease }}
            >
                <div className="container nav-wrap">
                    <NavLink className="brand" href={routes.home} aria-label={t('marketing.header.brand_aria_label')}>
                        <motion.img
                            src="/assets/images/rawasi-logo.png"
                            alt={t('marketing.header.logo_alt')}
                            width="200"
                            height="56"
                            initial={{ opacity: 0, y: -12 }}
                            animate={{ opacity: 1, y: 0 }}
                            transition={{ duration: 0.8, ease, delay: 0.3 }}
                        />
                    </NavLink>

                    <nav className="main-nav" aria-label={t('marketing.header.navigation_aria_label')}>
                        {links.map((name, index) => (
                            <motion.span
                                key={name}
                                initial={{ opacity: 0, y: -10 }}
                                animate={{ opacity: 1, y: 0 }}
                                transition={{ duration: 0.6, ease, delay: 0.4 + index * 0.06 }}
                            >
                                <NavLink href={routes[name]} className={isActive(name) ? 'active' : ''} aria-current={isActive(name) ? 'page' : undefined}>
                                    {isActive(name) && <motion.span layoutId="nav-pill" className="nav-pill" transition={{ type: 'spring', stiffness: 380, damping: 32 }} />}
                                    <span className="nav-label">{t(`marketing.header.${name}`)}</span>
                                </NavLink>
                            </motion.span>
                        ))}
                    </nav>

                    <motion.div
                        className="nav-actions"
                        initial={{ opacity: 0, y: -10 }}
                        animate={{ opacity: 1, y: 0 }}
                        transition={{ duration: 0.6, ease, delay: 0.75 }}
                    >
                        <a className="lang-switch" href={switchLocale.url} hrefLang={switchLocale.code} lang={switchLocale.code}>
                            <Icon name="globe" size={18} /> {switchLocale.label}
                        </a>
                        <NavLink className="btn btn-sm btn-glass" href={routes.contact}>{t('marketing.header.contact')}</NavLink>
                        <Magnetic>
                            <NavLink className="btn btn-sm btn-copper" href={routes.donate}>
                                <Icon name="heart" size={17} /> {t('home.hero_donate_button')}
                            </NavLink>
                        </Magnetic>

                        <button
                            className="menu-toggle"
                            type="button"
                            aria-label={t('marketing.header.menu_open')}
                            aria-expanded={open}
                            aria-controls="mobileMenu"
                            onClick={() => setOpen((value) => !value)}
                        >
                            <AnimatePresence mode="wait" initial={false}>
                                <motion.span
                                    key={open ? 'close' : 'menu'}
                                    initial={{ rotate: -90, opacity: 0 }}
                                    animate={{ rotate: 0, opacity: 1 }}
                                    exit={{ rotate: 90, opacity: 0 }}
                                    transition={{ duration: 0.2 }}
                                    style={{ display: 'grid' }}
                                >
                                    <Icon name={open ? 'close' : 'menu'} />
                                </motion.span>
                            </AnimatePresence>
                        </button>
                    </motion.div>
                </div>
            </motion.header>

            <AnimatePresence>
                {open && (
                    <motion.div
                        id="mobileMenu"
                        className="mobile-menu"
                        initial={{ clipPath: `circle(0% at ${origin})` }}
                        animate={{ clipPath: `circle(150% at ${origin})` }}
                        exit={{ clipPath: `circle(0% at ${origin})` }}
                        transition={{ duration: 0.7, ease }}
                    >
                        <motion.nav
                            initial="hidden"
                            animate="show"
                            exit="hidden"
                            variants={{ hidden: {}, show: { transition: { staggerChildren: 0.06, delayChildren: 0.2 } } }}
                        >
                            {links.map((name, index) => (
                                <motion.div
                                    key={name}
                                    variants={{ hidden: { opacity: 0, y: 40 }, show: { opacity: 1, y: 0, transition: { duration: 0.6, ease } } }}
                                >
                                    <NavLink href={routes[name]} className={isActive(name) ? 'active' : ''}>
                                        <small>0{index + 1}</small> {t(`marketing.header.${name}`)}
                                    </NavLink>
                                </motion.div>
                            ))}
                            <motion.div
                                className="mobile-actions"
                                variants={{ hidden: { opacity: 0, y: 20 }, show: { opacity: 1, y: 0, transition: { duration: 0.6, ease } } }}
                            >
                                <a className="lang-switch" href={switchLocale.url} hrefLang={switchLocale.code}>
                                    <Icon name="globe" size={18} /> {switchLocale.label}
                                </a>
                                <NavLink className="btn btn-copper" href={routes.donate}>
                                    <Icon name="heart" size={18} /> {t('home.hero_donate_button')}
                                </NavLink>
                            </motion.div>
                        </motion.nav>
                    </motion.div>
                )}
            </AnimatePresence>
        </>
    );
}
