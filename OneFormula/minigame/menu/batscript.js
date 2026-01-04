class FortniteButton extends HTMLElement {
    constructor() {
      super();

      const TYPE = {
        PRIMARY: "primary",
        SECONDARY: "secondary",
      };


      const COLOR = {
        YELLOW: "yellow",
        BLUE: "blue",
      };

      this.type = this.getAttribute("type") || TYPE.PRIMARY;
        this.color = this.getAttribute('color') || COLOR.YELLOW;
      this.text = this.getAttribute("text") || "";
      this.subtext = this.getAttribute("subtext") || "";


    const shadow = this.attachShadow({ mode: 'open' });
      const style = document.createElement('style');






      style.textContent = `
          :host {
            --color-dark: 173,104,18;
            --color-medium: 244,203,76;
            --color-light: 252,214,82;
            --color-subtext: 255,209,49;
          }

            button {
              position: relative;
              width: 100%;
              height: 100%;
              border: none;
              outline: none;
              clip-path: inset(0);
              transition: clip-path 150ms linear;
            }

            .wrapper {
              position: absolute;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              transform: scale(1.04);
             overflow: hidden;
             background-color: blue;
             background: linear-gradient(0deg, rgba(0,84,255,1) 0%,
                         rgba(255,255,255,1) 2%,  rgba(255,255,255,1) 98%,
                         rgba(248,14,117,1) 100%);
            }


            .scrolling-bg {
              position: absolute;
              top: -100%;
              left: -100%;
              width: 400%;
              height: 400%;
              background: url('assets/images/background.svg');
              background-size: 100px;
              animation: 50s infinite infinite-scroll;
              animation-timing-function: linear;
            }
         


            button:hover, button:focus {
              clip-path: inset(-4% -4% -4% -4%);
            }


            button.${COLOR.BLUE} {
              --color-dark: 255, 0, 0;
              --color-medium: 0, 0, 0;
              --color-light: 0,0,255;
              --color-subtext: 255, 255, 255;
            }

            .vignette-bg {
              position: absolute;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background: radial-gradient(rgb(var(--color-medium)),
                          rgb(var(--color-dark)));
            }
         

            .radial-gradient {
              position: absolute;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background: radial-gradient(
                          rgba(var(--color-medium),1) 45%,
                          rgba(var(--color-medium), 0.5) 75%,
                          rgba(var(--color-dark),0) 100%);
            }


            .flash {
              position: absolute;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background: radial-gradient(rgb(var(--color-light)), 
                          rgb(var(--color-medium)));
              opacity: 0;
            }



            .bottom-gradient {
              position: absolute;
              top: 0;
              left: 0;
              width: 100%;
              height: 100%;
              background: linear-gradient(
                to top,
                rgba(var(--color-dark),1) 0%,
                rgba(var(--color-dark), 0.738) 19%,
                rgba(var(--color-dark), 0.541) 34%,
                rgba(var(--color-dark), 0.382) 47%,
                rgba(var(--color-dark), 0.278) 56.5%,
                rgba(var(--color-dark), 0.194) 65%,
                rgba(var(--color-dark), 0.126) 73%,
                rgba(var(--color-dark), 0.075) 80.2%,
                rgba(var(--color-dark), 0.042) 86.1%,
                rgba(var(--color-dark), 0.021) 91%,
                rgba(var(--color-dark), 0.008) 95.2%,
                rgba(var(--color-dark), 0.002) 98.2%,
                rgba(var(--color-dark), 0) 100%
              );
              transform: translateY(25%);
              transition: transform 150ms ease-out;
            }

            .bar {
              position: absolute;
              bottom: -1.5rem;
              left: 0;
              width: 100%;
              height: 3rem;
              background-color: white;
              transform: skew(0deg, -2deg) translateY(3rem);
              transition: transform 150ms ease-out;
            }
         
            .bar--${TYPE.SECONDARY} {
              bottom: -2rem;
            }
         


            .text-wrapper {
              position: absolute;
              bottom: 9%;
              left: 8.25%;
              width: 100%;
              display: flex;
              flex-direction: column;
              text-align: left;
              font-family: F1;
              text-transform: uppercase;
              transition: transform 150ms ease-out;
            }
         
            .text-wrapper--${TYPE.SECONDARY} {
              flex-direction: column-reverse;
              left: 9%;
              bottom: 11%;
            }
            
            .text {
              color: white;
              font-size: 3rem;
              line-height: 3.25rem;
              letter-spacing: 0.1rem;
              margin: 0.25rem 0 0 0;
            }
         
            .text--${TYPE.SECONDARY} {
              font-size: 1.7rem;
              line-height: 1.7rem;
              margin: 0.25rem 0 0 0;
              letter-spacing: 0.1rem;
            }
         
            .subtext {
              color: rgb(var(--color-subtext));
              font-size: 1.25rem;
              line-height: 1rem;
              letter-spacing: 0.1rem;
              margin: 0.25rem 0 0 0;
            }
         
            .subtext--${TYPE.SECONDARY} {
              font-size: 1.1rem;
              line-height: 1.1rem;
            }

            button > * {
              pointer-events: none;
            }
         
             button:hover > * > .bottom-gradient,
             button:focus > * > .bottom-gradient {
              transform: translateY(35%);
            }

            button:hover > * > .bar,
            button:focus > * > .bar {
              transform: skew(0deg, -2deg) translateY(0);
            }


            button:hover > * > .text-wrapper,
            button:focus > * > .text-wrapper {
              transform: skew(0deg, -2deg) translateY(-1rem);
            }

   @keyframes infinite-scroll {
     from {
       transform: rotate(15deg) translateX(0px);
     }
   
     to {
       transform: rotate(15deg) translateX(-100px);
       // translateX's value is the background-size of .scrolling-bg
     }
   }

  
    `;
  


    shadow.innerHTML = `
    <button class="${this.color}">
        <div class="wrapper">
          <div class="vignette-bg"></div>
          <div class="scrolling-bg"></div>
          <div class="radial-gradient"></div>
          <div class="flash"></div>
          <div class="bottom-gradient"></div>
          <slot></slot>
          <div class="bottom-gradient"></div>
          <div class="text-wrapper text-wrapper--${this.type}">
            <h2 class="text text--${this.type}">${this.text}</h2>
            <p class="subtext subtext--${this.type}">${this.subtext}</p>
          </div>
         <div class="bar bar--${this.type}"></div>
        </div>
      </button>
    `;
 

 
    shadow.prepend(style);
  }


  

  connectedCallback() {
    this.shadowRoot.querySelector('button').addEventListener('click', () => {
      window.location.href = this.getAttribute('data-url');
    })
    this.addEventListener("mouseover", this.mouseOverListener);
    this.addEventListener("focus", this.focusListener);
    this.addEventListener("mouseout", this.mouseOutListener);
    this.addEventListener("blur", this.blurListener);
  }
 
  disconnectedCallback() {
    this.removeEventListener("mouseover", this.mouseOverListener);
    this.removeEventListener("focus", this.focusListener);
    this.removeEventListener("mouseout", this.mouseOutListener);
    this.removeEventListener("blur", this.blurListener);
  }


  mouseOverListener() {
    this.playFlashAnimation();
   this.toggleHoverClassOnChildren();
  }


  focusListener() {
    this.playFlashAnimation();
   this.toggleFocusClassOnChildren();
  }


  mouseOutListener() {
    this.toggleHoverClassOnChildren();
   }
   
   blurListener() {
     this.toggleFocusClassOnChildren();
    }
   
    



 toggleHoverClassOnChildren() {
  Array.from(this.children).forEach((child) => {
    child.classList.toggle("hovered");
  });
}

toggleFocusClassOnChildren() {
  Array.from(this.children).forEach((child) => {
    child.classList.toggle("focused");
  });
}


playFlashAnimation() {
  this.shadowRoot
    .querySelector(".flash")
    .animate(
      [
        { opacity: "0" },
        { opacity: "0.5", offset: 0.15 },
        { opacity: "0" }
      ],
      {
        fill: "forwards",
        duration: 500,
      }
    );
}

}

customElements.define('fortnite-button', FortniteButton);

class FortniteButtonImage extends HTMLElement {
  constructor() {
    super();

   this.src = this.getAttribute("src") || "#";
   this.top = this.getAttribute("top") || "";
   this.right = this.getAttribute("right") || "";
   this.bottom = this.getAttribute("bottom") || "";
   this.left = this.getAttribute("left") || "";
   this.width = this.getAttribute("width") || "";
   this.transformOrigin = this.getAttribute("transform-origin")
                          || "50% right";
   this.hoverScale = this.getAttribute("hover-scale") || "1";
   this.hoverX = this.getAttribute("hover-x") || "0";
   this.hoverY = this.getAttribute("hover-y") || "0";

    const shadow = this.attachShadow({ mode: "open" });
    const style = document.createElement("style");


    style.textContent = `
    img {
      position: absolute;
      max-width: max-content;
      top: ${this.top};
      right: ${this.right};
      bottom: ${this.bottom};
      left: ${this.left};
      width: ${this.width};
      transform-origin: ${this.transformOrigin};
      transition: transform 150ms linear;
    }
      
    :host(.hovered) > img,
   :host(.focused) > img {
     transform: scale(${this.hoverScale})
                translate(${this.hoverX}, ${this.hoverY});
   }
    `;

   shadow.innerHTML = `
     <img src="${this.src}">
    `;

   shadow.prepend(style);
 }



}



customElements.define("fortnite-button-image", FortniteButtonImage);
  



  

