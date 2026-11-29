<?php

namespace App\Enums;

enum FontAwesomeIcon: string
{
    // Mapping & GIS
    case MapMarkedAlt   = 'fas fa-map-marked-alt';
    case Map            = 'fas fa-map';
    case MapMarkerAlt   = 'fas fa-map-marker-alt';
    case LayerGroup     = 'fas fa-layer-group';
    case Globe          = 'fas fa-globe';
    case Compass        = 'fas fa-compass';
    case Satellite      = 'fas fa-satellite';
    case DrawPolygon    = 'fas fa-draw-polygon';
    case Route          = 'fas fa-route';

    // Bisnis & Layanan
    case Award          = 'fas fa-award';
    case Handshake      = 'fas fa-handshake';
    case Tools          = 'fas fa-tools';
    case Cogs           = 'fas fa-cogs';
    case ChartBar       = 'fas fa-chart-bar';
    case ChartLine      = 'fas fa-chart-line';
    case Briefcase      = 'fas fa-briefcase';
    case ClipboardCheck = 'fas fa-clipboard-check';
    case Tasks          = 'fas fa-tasks';
    case Retweet        = 'fas fa-retweet';
    case Donate         = 'fas fa-donate';
    case ShieldAlt      = 'fas fa-shield-alt';
    case Bolt           = 'fas fa-bolt';
    case CheckDouble    = 'fas fa-check-double';
    case ThumbsUp       = 'fas fa-thumbs-up';

    // Orang & Tim
    case UserFriends    = 'fas fa-user-friends';
    case Users          = 'fas fa-users';
    case UserTie        = 'fas fa-user-tie';
    case User           = 'fas fa-user';
    case Star           = 'fas fa-star';
    case Medal          = 'fas fa-medal';
    case IdCard         = 'fas fa-id-card';

    // Komunikasi
    case Whatsapp       = 'fab fa-whatsapp';
    case Phone          = 'fas fa-phone';
    case PhoneAlt       = 'fas fa-phone-alt';
    case Envelope       = 'fas fa-envelope';
    case Comments       = 'fas fa-comments';
    case Comment        = 'fas fa-comment-alt';
    case Headset        = 'fas fa-headset';
    case PaperPlane     = 'fas fa-paper-plane';

    // Media Sosial
    case Instagram      = 'fab fa-instagram';
    case FacebookF      = 'fab fa-facebook-f';
    case Twitter        = 'fab fa-twitter';
    case Youtube        = 'fab fa-youtube';
    case Linkedin       = 'fab fa-linkedin';
    case Telegram       = 'fab fa-telegram-plane';

    // UI Umum
    case Check          = 'fas fa-check';
    case CheckCircle    = 'fas fa-check-circle';
    case InfoCircle     = 'fas fa-info-circle';
    case History        = 'fas fa-history';
    case Code           = 'fas fa-code';
    case Link           = 'fas fa-link';
    case ChevronRight   = 'fas fa-chevron-right';
    case ArrowRight     = 'fas fa-arrow-right';
    case Clock          = 'fas fa-clock';
    case CalendarAlt    = 'fas fa-calendar-alt';
    case Home           = 'fas fa-home';
    case Image          = 'fas fa-image';
    case Camera         = 'fas fa-camera';
    case Search         = 'fas fa-search';
    case Flag           = 'fas fa-flag';
    case Fire           = 'fas fa-fire';
    case Heart          = 'fas fa-heart';
    case Cloud          = 'fas fa-cloud';
    case Database       = 'fas fa-database';
    case Server         = 'fas fa-server';
    case Laptop         = 'fas fa-laptop';
    case MobileAlt      = 'fas fa-mobile-alt';
    case FileAlt        = 'fas fa-file-alt';
    case Download       = 'fas fa-download';
    case Upload         = 'fas fa-upload';
    case List           = 'fas fa-list';
    case Th             = 'fas fa-th';
    case Cog            = 'fas fa-cog';
    case Cube           = 'fas fa-cube';
    case Cubes          = 'fas fa-cubes';

    public function label(): string
    {
        return match ($this) {
            // Mapping & GIS
            self::MapMarkedAlt   => 'Map Marked Alt',
            self::Map            => 'Map',
            self::MapMarkerAlt   => 'Map Marker Alt',
            self::LayerGroup     => 'Layer Group',
            self::Globe          => 'Globe',
            self::Compass        => 'Compass',
            self::Satellite      => 'Satellite',
            self::DrawPolygon    => 'Draw Polygon',
            self::Route          => 'Route',

            // Bisnis & Layanan
            self::Award          => 'Award',
            self::Handshake      => 'Handshake',
            self::Tools          => 'Tools',
            self::Cogs           => 'Cogs',
            self::ChartBar       => 'Chart Bar',
            self::ChartLine      => 'Chart Line',
            self::Briefcase      => 'Briefcase',
            self::ClipboardCheck => 'Clipboard Check',
            self::Tasks          => 'Tasks',
            self::Retweet        => 'Retweet',
            self::Donate         => 'Donate',
            self::ShieldAlt      => 'Shield Alt',
            self::Bolt           => 'Bolt',
            self::CheckDouble    => 'Check Double',
            self::ThumbsUp       => 'Thumbs Up',

            // Orang & Tim
            self::UserFriends    => 'User Friends',
            self::Users          => 'Users',
            self::UserTie        => 'User Tie',
            self::User           => 'User',
            self::Star           => 'Star',
            self::Medal          => 'Medal',
            self::IdCard         => 'ID Card',

            // Komunikasi
            self::Whatsapp       => 'WhatsApp',
            self::Phone          => 'Phone',
            self::PhoneAlt       => 'Phone Alt',
            self::Envelope       => 'Envelope',
            self::Comments       => 'Comments',
            self::Comment        => 'Comment',
            self::Headset        => 'Headset',
            self::PaperPlane     => 'Paper Plane',

            // Media Sosial
            self::Instagram      => 'Instagram',
            self::FacebookF      => 'Facebook',
            self::Twitter        => 'Twitter',
            self::Youtube        => 'YouTube',
            self::Linkedin       => 'LinkedIn',
            self::Telegram       => 'Telegram',

            // UI Umum
            self::Check          => 'Check',
            self::CheckCircle    => 'Check Circle',
            self::InfoCircle     => 'Info Circle',
            self::History        => 'History',
            self::Code           => 'Code',
            self::Link           => 'Link',
            self::ChevronRight   => 'Chevron Right',
            self::ArrowRight     => 'Arrow Right',
            self::Clock          => 'Clock',
            self::CalendarAlt    => 'Calendar Alt',
            self::Home           => 'Home',
            self::Image          => 'Image',
            self::Camera         => 'Camera',
            self::Search         => 'Search',
            self::Flag           => 'Flag',
            self::Fire           => 'Fire',
            self::Heart          => 'Heart',
            self::Cloud          => 'Cloud',
            self::Database       => 'Database',
            self::Server         => 'Server',
            self::Laptop         => 'Laptop',
            self::MobileAlt      => 'Mobile Alt',
            self::FileAlt        => 'File Alt',
            self::Download       => 'Download',
            self::Upload         => 'Upload',
            self::List           => 'List',
            self::Th             => 'Grid (Th)',
            self::Cog            => 'Cog',
            self::Cube           => 'Cube',
            self::Cubes          => 'Cubes',
        };
    }

    /**
     * Returns options array for Filament Select with HTML icon preview.
     *
     * @return array<string, string>
     */
    public static function options(): array
    {
        return collect(self::cases())
            ->mapWithKeys(fn (self $case) => [
                $case->value => "<span style='display:inline-flex;align-items:center;gap:8px'><i class='{$case->value}' style='width:16px;text-align:center'></i><span>{$case->label()}</span></span>",
            ])
            ->toArray();
    }
}
