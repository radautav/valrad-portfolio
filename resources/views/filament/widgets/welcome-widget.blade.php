<x-filament-widgets::widget>

    <style>
        .valrad-welcome {
            position: relative;
            overflow: hidden;
            padding: 36px;
            border: 1px solid #18375d;
            border-radius: 18px;
            background: linear-gradient(115deg, #071326 0%, #0b1e38 60%, #102d50 100%);
            color: #fff;
            box-shadow: 0 12px 35px rgba(0, 0, 0, .18);
        }

        .valrad-welcome::before {
            content: "";
            position: absolute;
            width: 300px;
            height: 300px;
            right: -80px;
            top: -130px;
            border-radius: 50%;
            background: rgba(14, 165, 233, .13);
            filter: blur(45px);
        }

        .valrad-welcome-content {
            position: relative;
            z-index: 1;
        }

        .valrad-welcome-label {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: #38bdf8;
            font-size: 12px;
            font-weight: 700;
            letter-spacing: 3px;
            text-transform: uppercase;
        }

        .valrad-welcome-dot {
            width: 9px;
            height: 9px;
            border-radius: 50%;
            background: #38bdf8;
            box-shadow: 0 0 12px #38bdf8;
        }

        .valrad-welcome-title {
            margin: 0 0 12px;
            font-size: clamp(27px, 4vw, 40px);
            font-weight: 800;
            letter-spacing: -1px;
            line-height: 1.2;
            color: #fff;
        }

        .valrad-welcome-title span {
            color: #38bdf8;
        }

        .valrad-welcome-subtitle {
            margin-bottom: 26px;
            color: #cbd5e1;
            font-size: 16px;
        }

        .valrad-welcome-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }

        .valrad-welcome-tag {
            padding: 8px 13px;
            border: 1px solid rgba(56, 189, 248, .25);
            border-radius: 8px;
            background: rgba(56, 189, 248, .08);
            color: #bae6fd;
            font-size: 12px;
            font-weight: 600;
        }

        @media (max-width: 640px) {
            .valrad-welcome {
                padding: 25px 20px;
            }
        }
    </style>

    <div class="valrad-welcome">
        <div class="valrad-welcome-content">

            <div class="valrad-welcome-label">
                <span class="valrad-welcome-dot"></span>
                VALRAD DIGITAL STUDIO
            </div>

            <h1 class="valrad-welcome-title">
                {{ __('Welcome to') }} <span>VALRAD</span>
            </h1>

            <p class="valrad-welcome-subtitle">
                Ideas into Digital Reality.
                <br>
                {{ __('Admin welcome description') }}
            </p>

            <div class="valrad-welcome-tags">
                <span class="valrad-welcome-tag">
                    {{ __('Creative Design') }}
                </span>

                <span class="valrad-welcome-tag">
                    {{ __('Web Development') }}
                </span>

                <span class="valrad-welcome-tag">
                    {{ __('Digital Solutions') }}
                </span>
            </div>

        </div>
    </div>

</x-filament-widgets::widget>