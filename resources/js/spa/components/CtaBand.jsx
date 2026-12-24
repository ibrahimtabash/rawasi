import { motion } from 'motion/react';
import Icon from './Icon';
import NavLink from './NavLink';
import { ease, Magnetic } from './motion';
import { useLocale, useT } from '../lib/i18n';

export default function CtaBand({ title, text, primary, primaryHref, showDonate = true, spaced = false }) {
    const t = useT();
    const { routes } = useLocale();

    return (
        <section className="section tight" style={spaced ? undefined : { paddingTop: 0 }}>
            <div className="container">
                <motion.div
                    className="cta-band"
                    initial={{ opacity: 0, y: 60, scale: 0.96 }}
                    whileInView={{ opacity: 1, y: 0, scale: 1 }}
                    viewport={{ once: true, margin: '0px 0px -80px 0px' }}
                    transition={{ duration: 1, ease }}
                >
                    <motion.span
                        className="cta-glow"
                        animate={{ scale: [1, 1.15, 1], opacity: [0.55, 0.8, 0.55] }}
                        transition={{ duration: 8, repeat: Infinity, ease: 'easeInOut' }}
                    />
                    <div className="inner">
                        <div>
                            <h2>{title ?? t('marketing.footer.impact_title')}</h2>
                            <p>{text ?? t('marketing.footer.impact_description')}</p>
                        </div>
                        <div className="actions">
                            <Magnetic>
                                <NavLink className="btn btn-copper" href={primaryHref ?? routes.contact}>
                                    {primary ?? t('marketing.footer.get_started')} <Icon name="arrow" size={18} flip />
                                </NavLink>
                            </Magnetic>
                            {showDonate && (
                                <NavLink className="btn btn-glass" href={routes.donate}>
                                    <Icon name="heart" size={18} /> {t('home.hero_donate_button')}
                                </NavLink>
                            )}
                        </div>
                    </div>
                </motion.div>
            </div>
        </section>
    );
}
