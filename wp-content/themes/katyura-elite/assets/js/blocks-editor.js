/**
 * KATYURA ELITE - Gutenberg Blocks Editor
 * Custom blocks for Homepage sections
 */

const { registerBlockType } = wp.blocks;
const { RichText, MediaUpload, InspectorControls, URLInput } = wp.blockEditor || wp.editor;
const { PanelBody, TextControl, Button } = wp.components;
const { __ } = wp.i18n;

/**
 * Hero Banner Block
 */
registerBlockType('katyura-elite/hero-banner', {
    title: __('Hero Banner', 'katyura-elite'),
    icon: 'format-image',
    category: 'katyura-elite',
    description: __('Full-width hero banner with background image and overlay text', 'katyura-elite'),

    attributes: {
        title: {
            type: 'string',
            default: 'ASTRA NOIR',
        },
        subtitle: {
            type: 'string',
            default: 'Introducing',
        },
        description: {
            type: 'string',
            default: 'Celestial Elegance. Limitless Luxury.',
        },
        buttonText: {
            type: 'string',
            default: 'Discover The Collection',
        },
        buttonLink: {
            type: 'string',
            default: '/collections/',
        },
        backgroundImage: {
            type: 'string',
            default: '',
        },
        backgroundImageId: {
            type: 'number',
            default: 0,
        },
    },

    edit: function (props) {
        const { attributes, setAttributes } = props;
        const { title, subtitle, description, buttonText, buttonLink, backgroundImage, backgroundImageId } = attributes;

        const onSelectImage = (media) => {
            setAttributes({
                backgroundImage: media.url,
                backgroundImageId: media.id,
            });
        };

        return [
            // Inspector Controls (Sidebar)
            <InspectorControls key="inspector">
                <PanelBody title={__('Hero Settings', 'katyura-elite')}>
                    <TextControl
                        label={__('Subtitle', 'katyura-elite')}
                        value={subtitle}
                        onChange={(value) => setAttributes({ subtitle: value })}
                        help={__('Small text above the main title', 'katyura-elite')}
                    />
                    <TextControl
                        label={__('Main Title', 'katyura-elite')}
                        value={title}
                        onChange={(value) => setAttributes({ title: value })}
                        help={__('Large hero title (e.g., ASTRA NOIR)', 'katyura-elite')}
                    />
                    <TextControl
                        label={__('Description', 'katyura-elite')}
                        value={description}
                        onChange={(value) => setAttributes({ description: value })}
                        help={__('Tagline below the title', 'katyura-elite')}
                    />
                    <TextControl
                        label={__('Button Text', 'katyura-elite')}
                        value={buttonText}
                        onChange={(value) => setAttributes({ buttonText: value })}
                    />
                    <TextControl
                        label={__('Button Link', 'katyura-elite')}
                        value={buttonLink}
                        onChange={(value) => setAttributes({ buttonLink: value })}
                        help={__('URL for the CTA button', 'katyura-elite')}
                    />
                </PanelBody>

                <PanelBody title={__('Background Image', 'katyura-elite')}>
                    <MediaUpload
                        onSelect={onSelectImage}
                        allowedTypes={['image']}
                        value={backgroundImageId}
                        render={({ open }) => (
                            <div>
                                {backgroundImage ? (
                                    <div style={{ marginBottom: '10px' }}>
                                        <img
                                            src={backgroundImage}
                                            alt={__('Hero background', 'katyura-elite')}
                                            style={{ width: '100%', height: 'auto' }}
                                        />
                                        <Button
                                            isSecondary
                                            onClick={open}
                                            style={{ marginTop: '10px', marginRight: '10px' }}
                                        >
                                            {__('Change Image', 'katyura-elite')}
                                        </Button>
                                        <Button
                                            isDestructive
                                            onClick={() => setAttributes({ backgroundImage: '', backgroundImageId: 0 })}
                                            style={{ marginTop: '10px' }}
                                        >
                                            {__('Remove Image', 'katyura-elite')}
                                        </Button>
                                    </div>
                                ) : (
                                    <Button isPrimary onClick={open}>
                                        {__('Upload Background Image', 'katyura-elite')}
                                    </Button>
                                )}
                            </div>
                        )}
                    />
                    <p style={{ fontSize: '12px', color: '#666', marginTop: '10px' }}>
                        {__('Recommended size: 1920x1080px (Full HD)', 'katyura-elite')}
                    </p>
                </PanelBody>
            </InspectorControls>,

            // Block Preview (Editor)
            <div
                key="editor"
                className="katyura-hero-editor"
                style={{
                    position: 'relative',
                    minHeight: '500px',
                    backgroundImage: backgroundImage ? `url(${backgroundImage})` : 'linear-gradient(135deg, #1a1614 0%, #3d2f28 50%, #1a1614 100%)',
                    backgroundSize: 'cover',
                    backgroundPosition: 'center',
                    display: 'flex',
                    alignItems: 'center',
                    justifyContent: 'center',
                    padding: '60px 20px',
                }}
            >
                <div
                    style={{
                        position: 'absolute',
                        top: 0,
                        left: 0,
                        right: 0,
                        bottom: 0,
                        background: 'linear-gradient(to bottom, rgba(10, 9, 8, 0.4) 0%, rgba(10, 9, 8, 0.6) 50%, rgba(10, 9, 8, 0.8) 100%)',
                    }}
                ></div>

                <div
                    style={{
                        position: 'relative',
                        zIndex: 10,
                        textAlign: 'center',
                        color: '#fff',
                        maxWidth: '800px',
                    }}
                >
                    <RichText
                        tagName="h3"
                        value={subtitle}
                        onChange={(value) => setAttributes({ subtitle: value })}
                        placeholder={__('Subtitle (e.g., Introducing)', 'katyura-elite')}
                        style={{
                            fontFamily: 'Montserrat, sans-serif',
                            fontSize: '1.2rem',
                            fontWeight: '300',
                            letterSpacing: '4px',
                            textTransform: 'uppercase',
                            color: '#c9a96e',
                            marginBottom: '10px',
                        }}
                    />

                    <RichText
                        tagName="h1"
                        value={title}
                        onChange={(value) => setAttributes({ title: value })}
                        placeholder={__('Main Title (e.g., ASTRA NOIR)', 'katyura-elite')}
                        style={{
                            fontFamily: 'Cormorant Garamond, serif',
                            fontSize: '5rem',
                            fontWeight: '700',
                            letterSpacing: '8px',
                            background: 'linear-gradient(135deg, #d4af37 0%, #ffffff 50%, #d4af37 100%)',
                            WebkitBackgroundClip: 'text',
                            WebkitTextFillColor: 'transparent',
                            marginBottom: '20px',
                        }}
                    />

                    <RichText
                        tagName="p"
                        value={description}
                        onChange={(value) => setAttributes({ description: value })}
                        placeholder={__('Description', 'katyura-elite')}
                        style={{
                            fontFamily: 'Cormorant Garamond, serif',
                            fontSize: '2rem',
                            fontStyle: 'italic',
                            marginBottom: '30px',
                        }}
                    />

                    <div
                        style={{
                            display: 'inline-block',
                            padding: '15px 40px',
                            background: 'linear-gradient(135deg, #d4af37, #c9a96e)',
                            color: '#1a1614',
                            fontFamily: 'Montserrat, sans-serif',
                            fontSize: '0.9rem',
                            fontWeight: '600',
                            letterSpacing: '2px',
                            textTransform: 'uppercase',
                            borderRadius: '4px',
                            cursor: 'pointer',
                        }}
                    >
                        {buttonText}
                    </div>
                </div>
            </div>
        ];
    },

    save: function () {
        // Server-side rendering
        return null;
    },
});

/**
 * Featured Collections Block
 */
registerBlockType('katyura-elite/featured-collections', {
    title: __('Featured Collections', 'katyura-elite'),
    icon: 'images-alt2',
    category: 'katyura-elite',
    description: __('Display featured collections from your couture portfolio', 'katyura-elite'),

    attributes: {
        numberOfItems: {
            type: 'number',
            default: 4,
        },
        title: {
            type: 'string',
            default: 'Featured Collections',
        },
        subtitle: {
            type: 'string',
            default: 'Latest Masterpieces from Our Atelier',
        },
    },

    edit: function (props) {
        const { attributes, setAttributes } = props;
        const { numberOfItems, title, subtitle } = attributes;

        return [
            <InspectorControls key="inspector">
                <PanelBody title={__('Collection Settings', 'katyura-elite')}>
                    <TextControl
                        label={__('Section Title', 'katyura-elite')}
                        value={title}
                        onChange={(value) => setAttributes({ title: value })}
                    />
                    <TextControl
                        label={__('Section Subtitle', 'katyura-elite')}
                        value={subtitle}
                        onChange={(value) => setAttributes({ subtitle: value })}
                    />
                    <TextControl
                        label={__('Number of Items', 'katyura-elite')}
                        type="number"
                        value={numberOfItems}
                        onChange={(value) => setAttributes({ numberOfItems: parseInt(value) })}
                        min="2"
                        max="12"
                    />
                </PanelBody>
            </InspectorControls>,

            <div key="editor" className="katyura-featured-editor" style={{ padding: '40px 20px', background: '#f8f6f4', textAlign: 'center' }}>
                <h2 style={{ fontFamily: 'Cormorant Garamond, serif', fontSize: '3rem', marginBottom: '10px' }}>
                    {title}
                </h2>
                <p style={{ fontFamily: 'Montserrat, sans-serif', fontSize: '1.1rem', color: '#6b6561', fontStyle: 'italic', marginBottom: '30px' }}>
                    {subtitle}
                </p>
                <div style={{
                    display: 'grid',
                    gridTemplateColumns: 'repeat(auto-fit, minmax(250px, 1fr))',
                    gap: '20px',
                    marginTop: '30px'
                }}>
                    {Array.from({ length: numberOfItems }, (_, i) => (
                        <div key={i} style={{
                            background: '#fff',
                            borderRadius: '8px',
                            overflow: 'hidden',
                            boxShadow: '0 4px 16px rgba(0,0,0,0.1)'
                        }}>
                            <div style={{
                                height: '300px',
                                background: `linear-gradient(135deg, ${['#1a1a2e', '#ffe5e5', '#ffd700', '#4a0e4e'][i % 4]} 0%, #ccc 100%)`
                            }}></div>
                            <div style={{ padding: '15px' }}>
                                <h3 style={{ fontFamily: 'Cormorant Garamond, serif', fontSize: '1.5rem' }}>
                                    Collection {i + 1}
                                </h3>
                                <p style={{ fontSize: '0.9rem', color: '#666' }}>Category</p>
                            </div>
                        </div>
                    ))}
                </div>
                <p style={{ marginTop: '20px', color: '#999', fontSize: '0.9rem' }}>
                    ℹ️ This will display the {numberOfItems} latest collections from your portfolio
                </p>
            </div>
        ];
    },

    save: function () {
        // Server-side rendering
        return null;
    },
});
