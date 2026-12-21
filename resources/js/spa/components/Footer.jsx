import Icon from './Icon';
import NavLink from './NavLink';
import { Reveal, Stagger, StaggerItem } from './motion';
import { useLocale, useT } from '../lib/i18n';

export default function Footer() {
    const t = useT();
    const { routes, contactInfo } = useLocale();

    return (
        <footer className="site-footer">
            <Stagger className="container footer-grid">
                <StaggerItem className="footer-brand">
                    <NavLink href={routes.home} aria-label={t('marketing.header.brand_aria_label')}>
                        <img src="/assets/images/rawasi-logo.png" alt={t('marketing.header.logo_alt')} width="200" height="56" loading="lazy" />
                    </NavLink>
                    <p>{t('marketing.footer.description')}</p>
                </StaggerItem>

                <StaggerItem>
                    <h3>{t('marketing.footer.quick_links')}</h3>
                    <div className="footer-links">
                        <NavLink href={routes.home}>{t('marketing.footer.home')}</NavLink>
                        <NavLink href={routes.about}>{t('marketing.footer.about')}</NavLink>
                        <NavLink href={routes.products}>{t('marketing.footer.products')}</NavLink>
                        <NavLink href={routes.support}>{t('marketing.footer.support')}</NavLink>
                        <NavLink href={routes.donate}>{t('home.hero_donate_button')}</NavLink>
                    </div>
                </StaggerItem>

                <StaggerItem>
                    <h3>{t('marketing.footer.contact')}</h3>
                    <div className="footer-contact">
                        <a href={`tel:${contactInfo.phone}`}><Icon name="phone" size={18} /> <bdi dir="ltr">{contactInfo.phone_display}</bdi></a>
                        <a href={`mailto:${contactInfo.email}`}><Icon name="mail" size={18} /> <bdi dir="ltr">{contactInfo.email}</bdi></a>
                        <span><Icon name="pin" size={18} /> {t('marketing.footer.location')}</span>
                    </div>
                </StaggerItem>

                <StaggerItem className="footer-cta">
                    <h3>{t('marketing.footer.impact_title')}</h3>
                    <p>{t('marketing.footer.impact_description')}</p>
                    <NavLink className="btn btn-sm btn-copper" href={routes.contact}>
                        {t('marketing.footer.get_started')} <Icon name="arrow" size={18} flip />
                    </NavLink>
                </StaggerItem>
            </Stagger>

            <Reveal className="footer-word" y={60} aria-hidden="true">{t('marketing.site_name')}</Reveal>

            <div className="footer-bottom">
                <div className="container">
                    <span>© {new Date().getFullYear()} {t('marketing.site_name')}. {t('marketing.footer.rights')}</span>
                    <span>{t('marketing.footer.tagline')}</span>
                </div>
            </div>
        </footer>
    );
}
