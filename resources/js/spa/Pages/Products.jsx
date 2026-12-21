import { motion } from 'motion/react';
import Icon from '../components/Icon';
import NavLink from '../components/NavLink';
import PageHero from '../components/PageHero';
import CtaBand from '../components/CtaBand';
import { MediaFrame, Reveal, SplitTitle, Stagger, StaggerItem, Tilt } from '../components/motion';
import { useLocale, useT } from '../lib/i18n';

const products = { 50: 'product_50k.jpg', 25: 'product_25k.jpg', 10: 'product_10k.jpg', 5: 'product_5k.jpeg' };
const sizes = ['50', '25', '10', '5'];
const steps = ['01', '02', '03', '04'];

export default function Products() {
    const t = useT();
    const { routes } = useLocale();

    return (
        <>
            <PageHero
                image="/assets/images/product/product_bg.jpeg"
                eyebrow={t('products.hero.eyebrow')}
                crumb={t('marketing.header.products')}
                pageTitle={t('products.page_title')}
                title={t('products.hero.title')}
                description={t('products.hero.description')}
            />

            {/* Overview */}
            <section className="section">
                <div className="container split">
                    <div className="split-copy">
                        <Reveal as="span" className="eyebrow leaf">{t('products.market.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('products.market.title')} inView />
                        <Reveal as="p" className="lead" delay={0.1}>{t('products.market.description')}</Reveal>
                        <Stagger as="ul" className="check-list" delay={0.2}>
                            {[1, 2, 3].map((i) => (
                                <StaggerItem as="li" key={i}><Icon name="check" size={30} /> {t(`home.product_benefit_${i}`)}</StaggerItem>
                            ))}
                        </Stagger>
                    </div>
                    <MediaFrame src="/assets/images/product/rawasi.jpeg" alt={t('products.market.image_alt')} ratio="3 / 2" />
                </div>
            </section>

            {/* Products */}
            <section className="section stone">
                <div className="container">
                    <div className="section-head center">
                        <Reveal as="span" className="eyebrow">{t('products.list.eyebrow')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('products.list.title')} inView />
                    </div>
                    <Stagger className="product-grid" gap={0.1}>
                        {sizes.map((size) => (
                            <StaggerItem key={size} style={{ display: 'grid' }}>
                                <Tilt className="product-card">
                                    <figure>
                                        <img src={`/assets/images/product/${products[size]}`} alt={`${t('products.bag_alt')} ${size} ${t('products.kg')}`} loading="lazy" />
                                        <motion.span
                                            className="product-size"
                                            initial={{ scale: 0, rotate: -40 }}
                                            whileInView={{ scale: 1, rotate: 0 }}
                                            viewport={{ once: true }}
                                            transition={{ type: 'spring', stiffness: 260, damping: 16, delay: 0.4 }}
                                        >
                                            {size}<small>{t('products.kg')}</small>
                                        </motion.span>
                                    </figure>
                                    <div className="product-body">
                                        <span className="tag">{t(`products.items.${size}.description`)}</span>
                                        <h3>{t(`products.items.${size}.title`)}</h3>
                                        <NavLink className="link-arrow" href={routes.contact}>
                                            {t('products.request_info')} <Icon name="arrow" size={18} flip />
                                        </NavLink>
                                    </div>
                                </Tilt>
                            </StaggerItem>
                        ))}
                    </Stagger>
                </div>
            </section>

            {/* How to use */}
            <section className="section">
                <div className="container">
                    <div className="section-head center">
                        <Reveal as="span" className="eyebrow">{t('products.list.title')}</Reveal>
                        <SplitTitle as="h2" className="title" html={t('products.usage.title')} inView />
                    </div>
                    <Stagger className="steps" gap={0.14}>
                        {steps.map((step) => (
                            <StaggerItem as="article" className="step card" key={step}>
                                <b>{step}</b>
                                <h3>{t(`products.usage.steps.${step}.title`)}</h3>
                                <p>{t(`products.usage.steps.${step}.description`)}</p>
                            </StaggerItem>
                        ))}
                    </Stagger>
                    <Reveal as="p" className="note" delay={0.2}><Icon name="info" size={22} /> {t('products.usage.safety_note')}</Reveal>
                </div>
            </section>

            <CtaBand />
        </>
    );
}
