document.addEventListener("DOMContentLoaded", function () {
    const mmwSiteRoot = window.MMW_SITE_ROOT || "";

    let floatingCSS = `
    <style>
    /* Floating side wrapper */
    .social-floating-right,
    .floating-iconss{
        position:fixed;
        top:60%;
        transform:translateY(-50%);
        z-index:99999;
        display:flex;
        flex-direction:column;
        gap:14px;
    }

    .social-floating-right{
        right:18px;
    }

    .floating-iconss{
        left:18px;
    }

    /* Common button */
    .social-icons,
    .icons{
        width:40px;
        height:40px;
        background:#ffffff;
        border:2px solid #F4C600;
        border-radius:16px;
        display:flex;
        align-items:center;
        justify-content:center;
        text-decoration:none;
        position:relative;
        box-shadow:0 10px 0 #F4C600;
        transition:all .25s ease;
    }

    .social-icons img,
    .icons img{
        width:27px;
        height:27px;
        object-fit:contain;
    }

    .social-icons:hover,
    .icons:hover{
        transform:translateY(6px);
        box-shadow:0 4px 0 #F4C600;
    }

    .icons span{
        position:absolute;
        left:47px;
        background:#F4C600;
        color:#fff;
        padding:7px 14px;
        border-radius:8px;
        font-size:13px;
        font-weight:600;
        white-space:nowrap;
        opacity:0;
        visibility:hidden;
        transform:scale(.8);
        transition:.25s ease;
    }

    .icons:hover span{
        opacity:1;
        visibility:visible;
        transform:scale(1);
    }

    .social-icons::after{
        position:absolute;
        right:47px;
        background:#222;
        color:#fff;
        padding:7px 14px;
        border-radius:8px;
        font-size:13px;
        font-weight:600;
        white-space:nowrap;
        opacity:0;
        visibility:hidden;
        transform:scale(.8);
        transition:.25s ease;
    }

    .social-icons:hover::after{
        opacity:1;
        visibility:visible;
        transform:scale(1);
    }

    .mail-icons::after{content:"Enquiry";}
    .whatsapp-icons::after{content:"WhatsApp";}
    .call-icons::after{content:"Call";}
    .insta-icons::after{content:"Instagram";}
    .facebook-icons::after{content:"Facebook";}
    .youtube-icons::after{content:"YouTube";}
    .pinterest-icons::after{content:"Pinterest";}
    .location-icons::after{content:"Location";}

    @media(max-width:768px){
        .social-floating-right,
        .floating-iconss{
            top:70%;
            gap:8px;
            z-index:99980;
            display:flex;
        }

        .social-floating-right{
            right:8px;
        }

        .floating-iconss{
            left:8px;
        }

        .social-icons,
        .icons{
            width:40px;
            height:40px;
            border-width:1px;
            border-radius:10px;
            box-shadow:0 5px 0 #F4C600;
        }

        .social-icons img,
        .icons img{
            width:19px;
            height:19px;
        }

        .social-icons::after,
        .icons span{
            display:none;
        }

        .social-icons:hover,
        .icons:hover{
            transform:none;
            box-shadow:0 5px 0 #F4C600;
        }
    }

    @media(max-width:390px){
        .social-floating-right{
            right:5px;
        }

        .social-icons,
        .icons{
            width:28px;
            height:28px;
        }

        .social-icons img,
        .icons img{
            width:18px;
            height:18px;
        }
    }
    </style>
    `;

    let floatingHTML = `
   <div class="social-floating-right">

    <!-- Email -->
    <a href="javascript:void(0);"
       class="social-icons mail-icons"
       data-quote-modal
       title="Send Enquiry for Pharmaceutical Foil Printing Machine">
        <img src="${mmwSiteRoot}icon/gmail.png"
             alt="Send Enquiry for Pharmaceutical Foil Printing Machine"
             title="Send Enquiry for Pharmaceutical Foil Printing Machine">
    </a>

    <!-- WhatsApp -->
    <a href="https://wa.me/919988440777"
       class="social-icons whatsapp-icons"
       target="_blank"
       title="Pharmaceutical Foil Printing Machine Manufacturer WhatsApp">
        <img src="${mmwSiteRoot}icon/whatsapp.png"
             alt="Pharmaceutical Foil Printing Machine Manufacturer WhatsApp"
             title="Pharmaceutical Foil Printing Machine Manufacturer WhatsApp">
    </a>

    <!-- Call -->
    <a href="tel:+919988440777"
       class="social-icons call-icons"
       title="Call Pharmaceutical Foil Printing Machine Manufacturer">
        <img src="${mmwSiteRoot}icon/call.png"
             alt="Call Pharmaceutical Foil Printing Machine Manufacturer"
             title="Call Pharmaceutical Foil Printing Machine Manufacturer">
    </a>

    <!-- Instagram -->
    <a href="https://www.instagram.com/mohindramechanical/"
       class="social-icons insta-icons"
       target="_blank"
       title="Pharmaceutical Foil Printing Machine Manufacturer Instagram">
        <img src="${mmwSiteRoot}icon/instagram.png"
             alt="Pharmaceutical Foil Printing Machine Manufacturer Instagram"
             title="Pharmaceutical Foil Printing Machine Manufacturer Instagram">
    </a>

    <!-- Facebook -->
    <a href="https://www.facebook.com/mohindramechanicalworksdelhi/"
       class="social-icons facebook-icons"
       target="_blank"
       title="Pharmaceutical Foil Printing Machine Manufacturer Facebook">
        <img src="${mmwSiteRoot}icon/facebook.png"
             alt="Pharmaceutical Foil Printing Machine Manufacturer Facebook"
             title="Pharmaceutical Foil Printing Machine Manufacturer Facebook">
    </a>

    <!-- YouTube -->
    <a href="https://www.youtube.com/@mohindramechanicalworks"
       class="social-icons youtube-icons"
       target="_blank"
       title="Pharmaceutical Foil Printing Machine Manufacturer YouTube Channel">
        <img src="${mmwSiteRoot}icon/youtube.png"
             alt="Pharmaceutical Foil Printing Machine Manufacturer YouTube Channel"
             title="Pharmaceutical Foil Printing Machine Manufacturer YouTube Channel">
    </a>

    <!-- Pinterest -->
    <a href="https://in.pinterest.com/mmwmachine/"
       class="social-icons pinterest-icons"
       target="_blank"
       title="Pharmaceutical Foil Printing Machine Manufacturer Pinterest">
        <img src="${mmwSiteRoot}icon/pinterest.png"
             alt="Pharmaceutical Foil Printing Machine Manufacturer Pinterest"
             title="Pharmaceutical Foil Printing Machine Manufacturer Pinterest">
    </a>

    <!-- Google Map Location -->
    <a href="https://maps.app.goo.gl/twNdpRZwCSzvazGR8"
       class="social-icons location-icons"
       target="_blank"
       title="Pharmaceutical Packaging Printing Machine Location">
        <img src="${mmwSiteRoot}icon/locations.png"
             alt="Pharmaceutical Packaging Printing Machine Location"
             title="Pharmaceutical Packaging Printing Machine Location">
    </a>

</div>
    `;

    document.head.insertAdjacentHTML("beforeend", floatingCSS);
    document.body.insertAdjacentHTML("beforeend", floatingHTML);

});
