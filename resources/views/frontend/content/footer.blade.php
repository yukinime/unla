<div class="footer">
  <div class="container">
    <div class="row">
      <div class="col-md-6 col-lg-4">
        <div class="footer-about">
          <h3>Tentang Kami</h3>
          <a href="/">
                        @if (@$footer->logo == NULL)
                            <img class="img-responsive" src="{{asset('Assets/Frontend/img/logopasca.png')}}" alt="logo">
                        @else
                            <img class="img-responsive" src="{{asset('storage/images/logo/' .$footer->logo)}}" alt="logo">
                        @endif
                    </a>
          <p>
Pascasarjana Universitas Langlangbuana Bandung mulai diselenggarakan pada tahun akademik 2002/2003 dengan membuka Program Magister Bidang Kajian Utama Ilmu Pemerintahan melalui Surat keputusan Direktorat Jenderal perguruan Tinggi Departemen Pendidikan Nasional Nomor 196/D/T/2002 tertanggal 12 Februari 2002 (sejak tahun 2008 sudah berstatus Terkareditasi).          </p>
        </div>
      </div>
      <div class="col-md-6 col-lg-8">
        <div class="row">
          <div class="col-md-6 col-lg-4">
            <div class="footer-link">
              <h3>Link</h3>
              <a href="">Admisi</a>
              <a href="">E-learning </a>
              <a href="">Repository</a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="footer-link">
              <h3>Useful Link</h3>
              <a href="">Digital Library</a>
              <a href="">Jurnal</a>
              <a href="">SiPete</a>
            </div>
          </div>
          <div class="col-md-6 col-lg-4">
            <div class="footer-contact">
              <h3>Kontak</h3>
              <p><i class="fa fa-map-marker-alt"></i>Alamat: Jalan Raya Lemahmulya RT.008/RW.002, Gokgik, Ds.Lemahmulya, Kec. Majalaya, Kab. Karawang, Jawa Barat</p>
              <p><i class="fa fa-phone-alt"></i>+628551200046</p>
              <p><i class="fa fa-envelope"></i>pascasarjanaunlakarawang@gmail.com</p>
                <div class="footer-social">
    <a href="{{'https://www.twitter.com/',@$footer->twitter}}"><i class="fa-brands fa-x-twitter"></i></a>
    <a href="{{'https://www.facebook.com/',@$footer->facebook}}"><i class="fa-brands fa-facebook-f"></i></a>
    <a href=""><i class="fa-brands fa-youtube"></i></a>
    <a href="{{'https://www.instagram.com/',@$footer->instagram}}"><i class="fa-brands fa-instagram"></i></a>
    <a href="{{'https://www.linkedin.com/in',@$footer->linkedln}}"><i class="fa-brands fa-linkedin-in"></i></a>
  </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>
  <div class="container footer-menu">
    <div class="f-menu">
      <a href="">Terms of use</a>
      <a href="">Privacy policy</a>
      <a href="">Cookies</a>
      <a href="">Help</a>
      <a href="">FQAs</a>
    </div>
  </div>
  <div class="container copyright">
    <div class="row">
      <div class="col-md-6">
        <p>&copy; {{date('Y')}} <a href="#">Pasca Unla Karawang</a> All Right Reserved.</p>
      </div>
      <div class="col-md-6">
        <p>Designed By <a href="https://solusidigitalacademy.com/">SDA</a></p>
      </div>
    </div>
  </div>
</div>
<div class="chat-header" id="chat-header">
  <div class="avatar-container">
    <img src="https://pasca.unla.ac.id/wp-content/uploads/2020/07/logo-150x150.png" alt="Avatar">
    <div class="online-dot"></div>
  </div>
  <div class="chat-header-info">
    <h1 style="transform: translateY(2px);">Live Chat</h1>
    <div style="color: #eeeeee;">online</div>

  </div>
  <button class="close-btn" id="close-btn">&times;</button>
</div>
<div class="chat-content" id="chat-content">
</div>
<div class="message-input" id="message-input">
  <button class="whatsapp-btn" id="whatsapp-btn">Chat Sekarang</button>
</div>
<div class="chat-icon" id="chat-icon">
  <img src="https://upload.wikimedia.org/wikipedia/commons/6/6b/WhatsApp.svg" alt="WhatsApp">
</div>
<script>
// Animasi scroll
const observer=new IntersectionObserver(entries=>{entries.forEach(entry=>{if(entry.isIntersecting){entry.target.classList.add('visible')}})},{threshold:0.15});document.querySelectorAll('.fade-up').forEach(el=>observer.observe(el));document.addEventListener("DOMContentLoaded",()=>{const chatHeader=document.getElementById("chat-header");const chatContent=document.getElementById("chat-content");const messageInput=document.getElementById("message-input");const closeBtn=document.getElementById("close-btn");const whatsappBtn=document.getElementById("whatsapp-btn");const chatIcon=document.getElementById("chat-icon");let isFirstOpen=!0;let hasBeenOpened=!1;function showChat(){chatIcon.style.display="none";chatHeader.style.display="flex";chatContent.style.display="block";messageInput.style.display="flex";setTimeout(()=>{chatHeader.style.opacity="1";chatHeader.style.transform="translateY(0)";chatContent.style.opacity="1";chatContent.style.transform="translateY(0)";messageInput.style.opacity="1";messageInput.style.transform="translateY(0)"},50);if(isFirstOpen){setTimeout(showTypingIndicator,1000);isFirstOpen=!1}
hasBeenOpened=!0}
function hideChat(){chatHeader.style.opacity="0";chatHeader.style.transform="translateY(20px)";chatContent.style.opacity="0";chatContent.style.transform="translateY(20px)";messageInput.style.opacity="0";messageInput.style.transform="translateY(20px)";setTimeout(()=>{chatHeader.style.display="none";chatContent.style.display="none";messageInput.style.display="none";chatIcon.style.display="flex"},500)}
let autoOpenTimeout=setTimeout(()=>{if(!hasBeenOpened){showChat()}},3000);closeBtn.addEventListener("click",hideChat);chatIcon.addEventListener("click",(e)=>{e.preventDefault();clearTimeout(autoOpenTimeout);showChat()});whatsappBtn.addEventListener("click",()=>{window.open("https://api.whatsapp.com/send/?phone=%2B6285210988700&text&type=phone_number&app_absent=0","_blank")});function showTypingIndicator(){const typingIndicator=document.createElement("div");typingIndicator.className="typing-indicator";typingIndicator.innerHTML="<span></span><span></span><span></span>";chatContent.appendChild(typingIndicator);chatContent.scrollTop=chatContent.scrollHeight;setTimeout(()=>{typingIndicator.remove();showIncomingMessage()},3000)}
function showIncomingMessage(){const incomingMessage=document.createElement("div");incomingMessage.className="message received";incomingMessage.innerHTML = `Hallo kak, saya Halim staff Admin kampus Universitas Langlang Buana Karawang.<br><br>
Ada rencana kuliah di kampus kami kak? 😊`;chatContent.appendChild(incomingMessage);chatContent.scrollTop=chatContent.scrollHeight}})

let currentSlide=0;const slides=document.querySelectorAll(".slide");const totalSlides=slides.length;const slidesContainer=document.getElementById("slides");const indicators=document.querySelectorAll("#indicators button");const slider=document.getElementById("slider");let autoSlide;function showSlide(index){if(index>=totalSlides)currentSlide=0;else if(index<0)currentSlide=totalSlides-1;else currentSlide=index;slidesContainer.style.transform=`translateX(-${currentSlide * 100}%)`;indicators.forEach((btn,i)=>{btn.classList.toggle("active",i===currentSlide)})}
function nextSlide(){showSlide(currentSlide+1)}
function prevSlide(){showSlide(currentSlide-1)}
function goToSlide(i){showSlide(i)}
function startAutoSlide(){autoSlide=setInterval(nextSlide,5000)}
function stopAutoSlide(){clearInterval(autoSlide)}
slider.addEventListener("mouseenter",stopAutoSlide);slider.addEventListener("mouseleave",startAutoSlide);let startX=0;slider.addEventListener("touchstart",e=>startX=e.touches[0].clientX);slider.addEventListener("touchend",e=>{let endX=e.changedTouches[0].clientX;if(startX-endX>50)nextSlide();else if(endX-startX>50)prevSlide();});startAutoSlide();showSlide(0)
</script>

<!--<div class="footer-area-top">
    <div class="container">
        <div class="row">
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="footer-box">
                    <a href="/">
                        @if (@$footer->logo == NULL)
                            <img class="img-responsive" src="{{asset('Assets/Frontend/img/logopasca.png')}}" alt="logo">
                        @else
                            <img class="img-responsive" src="{{asset('storage/images/logo/' .$footer->logo)}}" alt="logo">
                        @endif
                    </a>
                    <div class="footer-about">
                        <p> {{@$footer->desc}} </p>
                    </div>
                    <ul class="footer-social">
                        <li><a href="{{'https://www.linkedin.com/in',@$footer->linkedln}}" target="_blank"><i class="fa fa-linkedin" aria-hidden="true"></i></a></li>
                        <li><a href="{{'https://www.twitter.com/',@$footer->twitter}}" target="_blank"><i class="fa fa-twitter" aria-hidden="true"></i></a></li>
                        <li><a href="{{'https://www.facebook.com/',@$footer->facebook}}" target="_blank"><i class="fa fa-facebook" aria-hidden="true"></i></a></li>
                        <li><a href="{{'https://www.instagram.com/',@$footer->instagram}}" target="_blank"><i class="fa fa-instagram" aria-hidden="true"></i></a></li>
                    </ul>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="footer-box">
                    <h3>Informasi</h3>
                    <ul class="corporate-address">
                        <li><i class="fa fa-phone" aria-hidden="true"></i><a href="tel:{{@$footer->telp}}"> {{@$footer->telp}}</a></li>
                        <li><i class="fa fa-envelope-o" aria-hidden="true"></i>{{@$footer->email}}</li>
                    </ul>
                    <div class="newsletter-area">
                        <h3>Ingin mendapat berita terupdate ?</h3>
                        <div class="input-group stylish-input-group">
                            <input type="text" placeholder="Masukan email kamu disini" class="form-control">
                            <span class="input-group-addon">
                                    <button type="submit">
                                        <i class="fa fa-paper-plane" aria-hidden="true"></i>
                                    </button>
                                </span>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-4 col-md-4 col-sm-6 col-xs-12">
                <div class="footer-box">
                    <h3>Photos</h3>
                    <ul class="flickr-photos">
                        <li>
                            <a href="#"><img class="img-responsive" src="{{asset('Assets/Frontend/img/footer/1.jpg')}}" alt="flickr"></a>
                        </li>
                        <li>
                            <a href="#"><img class="img-responsive" src="{{asset('Assets/Frontend/img/footer/2.jpg')}}" alt="flickr"></a>
                        </li>
                        <li>
                            <a href="#"><img class="img-responsive" src="{{asset('Assets/Frontend/img/footer/3.jpg')}}" alt="flickr"></a>
                        </li>
                        <li>
                            <a href="#"><img class="img-responsive" src="{{asset('Assets/Frontend/img/footer/4.jpg')}}" alt="flickr"></a>
                        </li>
                        <li>
                            <a href="#"><img class="img-responsive" src="{{asset('Assets/Frontend/img/footer/5.jpg')}}" alt="flickr"></a>
                        </li>
                        <li>
                            <a href="#"><img class="img-responsive" src="{{asset('Assets/Frontend/img/footer/6.jpg')}}" alt="flickr"></a>
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>
<div class="footer-area-bottom">
    <div class="container">
        <div class="row">
            <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12">
                <p>&copy; {{date('Y')}} <a href="http://andridesmana.pw/" target="_blank">Andri Desmana</a> All Rights Reserved.</p>
            </div>
            {{-- <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                <ul class="payment-method">
                    <li>
                        <a href="#"><img alt="payment-method" src="img/payment-method1.jpg"></a>
                    </li>
                    <li>
                        <a href="#"><img alt="payment-method" src="img/payment-method2.jpg"></a>
                    </li>
                    <li>
                        <a href="https://theidioms.com"><img alt="Idioms" src="img/payment-method3.jpg"></a>
                    </li>
                    <li>
                        <a href="#"><img alt="payment-method" src="img/payment-method4.jpg"></a>
                    </li>
                </ul>
            </div> --}}
        </div>
    </div>
</div>
-->