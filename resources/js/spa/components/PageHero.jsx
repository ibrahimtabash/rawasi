import { useRef } from 'react';
import { Head } from '@inertiajs/react';
import { motion, useScroll, useTransform } from 'motion/react';
import Icon from './Icon';
import NavLink from './NavLink';
import { ease, SplitTitle } from './motion';
import { useLocale, useT } from '../lib/i18n';

/** Inner-page hero: parallax background, breadcrumb and masked headline. */
export default function PageHero({ image, eyebrow, crumb, title, description, pageTitle }) {
    const t = useT();
    const { routes } = useLocale();
    const ref = useRef(null);
    const { scrollYProgress } = useScroll({ target: ref, offset: ['start start', 'end start'] });
    const bgY = useTransform(scrollYProgress, [0, 1], ['0%', '30%']);
    const bgScale = useTransform(scrollYProgress, [0, 1], [1.05, 1.18]);
    const contentY = useTransform(scrollYProgress, [0, 1], ['0%', '40%']);
    const contentOpacity = useTransform(scrollYProgress, [0, 0.8], [1, 0]);

    const fade = (delay) => ({
        initial: { opacity: 0, y: 24 },
        animate: { opacity: 1, y: 0 },
        transition: { duration: 0.9, ease, delay },
    });

    return (
        <section className="page-hero" ref={ref}>
            <Head title={`${pageTitle ?? crumb} | ${t('marketing.site_name')}`} />
            <motion.div className="page-hero-bg" style={{ backgroundImage: `url('${image}')`, y: bgY, scale: bgScale }} />
            <motion.div className="container" style={{ y: contentY, opacity: contentOpacity }}>
                <motion.nav className="breadcrumb" aria-label="breadcrumb" {...fade(0.5)}>
                    <NavLink href={routes.home}>{t('marketing.breadcrumb_home')}</NavLink>
                    <Icon name="arrow" size={14} flip />
                    <span aria-current="page">{crumb}</span>
                </motion.nav>
                {eyebrow && <motion.span className="eyebrow light" {...fade(0.6)}>{eyebrow}</motion.span>}
                <SplitTitle html={title} delay={0.65} />
                {description && <motion.p {...fade(1)}>{description}</motion.p>}
            </motion.div>
        </section>
    );
}
