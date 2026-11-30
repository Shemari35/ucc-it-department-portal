@extends('layouts.portal')

@section('title', 'Social Media | UCC IT Portal')

@section('content')

<section class="page-header">
    <div class="page-header-content">
        <h1>Connect With UCC</h1>
        <p>
            Stay connected with the University of the Commonwealth Caribbean.
            Follow our social media pages for university news, events and updates.
        </p>
    </div>
</section>

<section class="social-container">

    <div class="social-card">
        <h2>Facebook</h2>

        <p>
            Follow UCC for university news, announcements, events and updates.
        </p>

        <a href="https://www.facebook.com/UCCJamaica/"
           target="_blank"
           rel="noopener noreferrer">
            Visit UCC on Facebook
        </a>

        <div class="social-embed">
            <iframe
                title="UCC Facebook page"
                src="https://www.facebook.com/plugins/page.php?href=https%3A%2F%2Fwww.facebook.com%2FUCCJamaica%2F&tabs=timeline&width=340&height=450&small_header=false&adapt_container_width=true&hide_cover=false&show_facepile=true"
                width="100%"
                height="450"
                style="border:none;overflow:hidden"
                scrolling="no"
                frameborder="0"
                allowfullscreen="true"
                allow="autoplay; clipboard-write; encrypted-media; picture-in-picture; web-share">
            </iframe>
        </div>
    </div>

    <div class="social-card">
        <h2>Instagram</h2>

        <p>
            Explore university activities, events and campus highlights.
        </p>

        <a href="https://www.instagram.com/uccjamaica/"
           target="_blank"
           rel="noopener noreferrer">
            Visit UCC on Instagram
        </a>

        {{-- Instagram's official embed (blockquote + embed.js).
             If the script can't load, the link inside the blockquote still shows. --}}
        <div class="social-embed">
            <blockquote
                class="instagram-media"
                data-instgrm-permalink="https://www.instagram.com/uccjamaica/"
                data-instgrm-version="14"
                style="margin:0 auto; max-width:540px; width:100%;">
                <a href="https://www.instagram.com/uccjamaica/" target="_blank" rel="noopener noreferrer">
                    View @uccjamaica on Instagram
                </a>
            </blockquote>
        </div>
    </div>

    <div class="social-card">
        <h2>X (Twitter)</h2>

        <p>
            Stay informed about university announcements and updates.
        </p>

        <a href="https://x.com/uccjamaica"
           target="_blank"
           rel="noopener noreferrer">
            Visit UCC on X
        </a>

        {{-- X's official timeline embed (anchor + widgets.js).
             If the timeline can't load, the anchor stays as a normal link. --}}
        <div class="social-embed">
            <a
                class="twitter-timeline"
                data-height="450"
                data-dnt="true"
                href="https://twitter.com/uccjamaica">
                Posts by @uccjamaica
            </a>
        </div>
    </div>

</section>

{{-- Official embed scripts for Instagram and X --}}
<script async src="https://www.instagram.com/embed.js"></script>
<script async src="https://platform.twitter.com/widgets.js" charset="utf-8"></script>

@endsection
