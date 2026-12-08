@extends('layouts.navbar')

@section('section')
<section class="about-opaia">
    <div class="container">
        <div class="section-1 gradient-radial">
            <h1>ABOUT OPAIA</h1>
            <div class="line"></div>
            <p>A multinational group, headquartered in Dubai, born in Angola and built for the world.</p>
        </div>
        <div class="content-section box-grid">
                <div>
                    <p>Opaia Group drives sustainable development across infrastructure, industry, investment and trading — partnering with Angola's most ambitious vision. For more than two decades we have been building value across strategic sectors of the African economy.</p>
                </div>
                <div class="slides" id="slides">
                    <div class="slide ativar" data-duration="2500">
                        <h1 class="stat-number">20+</h1>
                        <h4>YEARS OF GROWTH</h4>
                    </div>
                    <div class="slide " data-duration="2500">
                        <img src="{{asset('img/ftp.avif')}}">
                        <div>
                            <h4>Engineering and Construction</h4>
                        </div>
                    </div>
                    <div class="slide ">
                        <h1 class="stat-number">5</h1>
                        <h4>BUSINESS UNITS</h4>
                    </div>

                    <div class="slide slide-dark-brand" data-duration="4500">
                        <span class="caption">OPAIA GROUP</span>
                    </div>

                    <div class="slide " data-duration="2500">
                        <h1 class="stat-number">1000+</h1>
                        <h4>PROFISSIONALS</h4>
                    </div>
                </div>
            </div>

        <div class="section-mission-vision content-section">
            <div class="mission">
                <h3>Our Mission</h3>
                <div class="line"></div>
                <p>A multinational group, headquartered in Dubai, born in Angola and built for the world.</p>
            </div>
            <div class="vision">
                <h3>Our Vision</h3>
                <div class="line"></div>
                <p>Lorem ipsum dolor sit amet consectetur, adipisicing elit. Quo culpa autem commodi, sequi atque totam architecto incidunt modi quae, fuga veniam. Natus doloribus consequatur illum.</p>
            </div>
        </div>

        <div class="about-company">
            <p>Industrila Leadership<br>Building Africa's Industrial Future Since 2002</p>
            <p>Stractegic Sector<br>5 Business Unit</p>
            <p>International Reach<br>3 Continents Operations and strategic interests across Africa, Europe and Middle East</p>
            <p>Engineering & Construction Expertise<br>[13] Municipal Water Systems Delivered in Angola</p>
            <p>Manufacturing Capacity<br>22,000 Cars and 1,000 Buses Annual production capacity at Angola’s only vehicle assembly plant</p>
            <p>Granular Urea Production<br>1.4M Tonnes Future annual production capacity</p>
            <p>Employment<br>3,500+ direct and indirect jobs created</p>
            <p>OPAIA Finance<br>USD 5 Billion+ Mobilised in strategic participations</p>
            <p>Investment in Invfrastructure <br>USD 2 Billion in projects under development/in the pipeline</p>
        </div>

        <div class="our-values">
            <h3>Our Values</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Integrity<br>We act with honesty, transparency, and accountability in everything we do, building trust with partners, clients, and communities.</p>
                <p>Industrial Ambition<br>We are builders of lasting industrial capacity. Our ambition goes beyond commercial success. We seek to create real, structural economic change across Africa. </p>
                <p>Excellence<br>We pursue the highest standards in performance, safety, and quality, continuously improving our people, processes, and outcomes.</p>
                <p>Long-Term Value Creation<br>We make disciplined decisions with a long-term perspective, prioritising sustainable growth, responsible capital allocation and enduring economic impact over short-term gains.</p>
                <p>Manufacturing Capacity<br>22,000 Cars and 1,000 Buses Annual production capacity at Angola’s only vehicle assembly plant</p>
                <p>Partnership<br>We believe in collaboration, working closely with governments, international partners, and local communities to achieve shared success.</p>
                <p>African Development<br>We are proudly rooted in Angola and fundamentally committed to Africa’s industrial future. Our expansion across the continent reflects a conviction that sustainable development requires homegrown industrial champions, regional value chains, and the progressive reduction of dependency on external markets.</p>
            </div>
        </div>

        <!-- Opaia fundation -->
        <div class="our-values opaia-fundantion">
            <h3>OPAIA Foundantion</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Opaia Group is committed to making a positive economic and social contribution wherever it operates, including through The OPAIA Foundation, which promotes entrepreneurialism among young people in Africa.</p>

                <p>The Opaia Group’s strategic objectives are structured around four major pillars: Development Effectiveness, Financial Sustainability, People Centricity, and Client Centricity.</p>
                <p>1. Industrialising Africa<br>Drive large-scale industrial development across strategic sectors, building the productive capacity that reduces Africa’s dependency on imported goods and enables local manufacturing, production, and value creation.</p>
                <p>2. Strengthening Food Security and Agricultural Productivity<br>Develop fertiliser production capacity, support agricultural industrialisation, and build supply chains that reliably deliver inputs to farmers.</p>
                <p>3. Building Strategic Industrial Value Chains<br>Create vertically integrated industrial ecosystems that generate compounding economic value and strengthen African industrial self-sufficiency.</p>
                <p>4. Developing Critical Infrastructure<br>Deliver large-scale infrastructure across water, energy, healthcare, education, and industrial sectors, directly contributing to Africa’s social and economic development and to the quality of life of its people.</p>
                <p>5. Facilitating Strategic Capital Mobilisation<br>Leverage sophisticated financing structures, including ECA-backed facilities, DFI relationships, public-private partnerships, and sovereign-linked instruments, to mobilise the capital required for transformational industrial and infrastructure development.</p>
                <p>6. Creating Employment and Technical Capability<br>Generate meaningful, sustainable employment and invest systematically in technical skills transfer, workforce development, and the long-term building of African human capital.</p>
                <p>7. Supporting Regional Trade and Pan-African Integration<br>Develop businesses and value chains that extend beyond Angola into the Democratic Republic of Congo, West Africa, and the broader continent, contributing to regional economic integration and sustainable cross-border development.</p>
            </div>
        </div>

        <!-- History -->
        <div class="our-values opaia-history">
            <h3>Foundantion & History</h3>
            <div class="line"></div>
            <div class="about-company">
                <p>Founded in 2002 by Agostinho Kapaia, Opaia Group began as a technology business, providing IT equipment and services to public and private sector institutions at a moment when Angola was emerging from a prolonged period of conflict and entering a new chapter of national reconstruction. From the outset, the Group’s founder understood that Africa’s transformation would require more than imports and services. It would require industry, infrastructure, productive capacity, and strategic investment built from within.</p>

                <p>From these origins in information technology, Mr. Kapaia and his team expanded progressively into civil construction, trading, infrastructure development, and ultimately into the strategic industrial sectors that define Opaia Group today: fertiliser production, automotive assembly, engineering and construction, mining, and finance.</p>

                <p>This deliberate evolution was driven by a long-term belief that Africa needed homegrown industrial champions: businesses capable of manufacturing, producing, and delivering strategic goods and services locally rather than perpetuating dependency on foreign markets.</p>

                <p>Today, Opaia Group is consolidated under Opaia Group Holding Limited (DIFC), with operations and strategic interests spanning three continents. Angola remains the Group’s industrial and operational centre of gravity, while its expanding presence across West Africa signals the next chapter of industrial ambition that has been building for more than two decades.</p>
                <p>The timeline below captures key moments in Opaia Group’s industrial and infrastructure journey, providing evidence of the Group’s evolving execution capability, growing ambition, and deepening contribution to Africa’s development.</p>

                <p>These milestones highlight Opaia Group’s continued commitment to practical, large-scale solutions that drive long-term growth and community impact.</p>
            </div>
        </div>

        <!-- About plus -->

        <div class="about-plus">
            <div class="vision">
                <h3>2014 – Water Supply Systems, 13 Municipal Headquarters, Angola</h3>
                <div class="line"></div>
                <p>Opaia Group delivered water supply infrastructure across 13 municipal headquarters in Angola, including pumping systems, treatment capacity, elevated storage tanks, and household distribution networks. These projects expanded access to potable water for communities across the country, directly improving public health and quality of life.</p>
            </div>
            <div class="vision">
                <h3>2014 – Construction, Supply and Assembly of Water Treatment Station – ETA Luanda, MINDEVP</h3>
                <div class="line"></div>
                <p>Delivery of a major water treatment facility in Luanda in collaboration with the Ministry of Urban Development and Public Works, reinforcing the capital’s water infrastructure capacity.</p>
            </div>
            <div class="vision">
                <h3>2014 – Diesel Thermal Power Station, Capopa, Malanje, Angola – MINEA</h3>
                <div class="line"></div>
                <p>Construction and commissioning of a five-unit thermal power station with approximately 3.9 MW per unit of installed generating capacity, including transformers, auxiliary services, and emergency generation systems. This project supported Angola’s energy access agenda in remote and underserved areas.</p>
            </div>
            <div class="vision">
                <h3>2014 – Photovoltaic Energy Solutions, Industrial Pole of Viana, Luanda</h3>
                <div class="line"></div>
                <p>Development of solar photovoltaic energy infrastructure for an industrial warehouse complex, including public solar lighting systems, demonstrating an early commitment to sustainable energy solutions.</p>
            </div>
            <div class="vision">
                <h3>2014 – Quiculungo Power Line, Cuanza Norte, Angola</h3>
                <div class="line"></div>
                <p>Construction of a 15 km power line with associated transformer capacity of 2.5 MVA, extending electricity access to underserved communities in Cuanza Norte Province.</p>
            </div>
            <div class="vision">
                <h3>2015 – Moxico Small Water Systems, Angola (“Water for All” Programme)</h3>
                <div class="line"></div>
                <p>Delivery of community-scale water systems across Moxico Province, incorporating submersible pumping, hydraulic treatment, elevated reservoir storage, and household distribution networks under Angola’s national water access programme.</p>
            </div>
            <div class="vision">
                <h3>2015 – 15-Room School, Camanongue</h3>
                <div class="line"></div>
                <p>Construction of a new school facility, directly contributing to Angola’s national education infrastructure programme.</p>
            </div>
            <div class="vision">
                <h3>2016 – Hotel Ekuikui I, Huambo, Angola</h3>
                <div class="line"></div>
                <p>Construction of a 4-star, 70-room hotel in Huambo, supporting the development of Angola’s hospitality and tourism infrastructure.</p>
            </div>
            <div class="vision">
                <h3>2016 – School of 22 Rooms, Amílcar Cabral, Malanje, Angola</h3>
                <div class="line"></div>
                <p>Construction of a major school facility in Malanje Province, supporting the national education agenda.</p>
            </div>
            <div class="vision">
                <h3>2016 – Luquembo Mother and Child Centre</h3>
                <div class="line"></div>
                <p>Delivery of a specialist maternal and child healthcare facility, directly supporting Angola’s healthcare infrastructure and community wellbeing objectives.</p>
            </div>
        </div>
        <!-- Chairman -->
        <div class="our-values opaia-chairman">
            <h3>A Message from Our Chairman</h3>
            <div class="line"></div>
            <div class="about-company">
                <p id="line-vertical">ITwas emerging from the Group’s founder understood that Africa’s transformation would require more than imports and services. It would require industry, infrastructure, productive capacity, and strategic investment built from within.</p>

                <p>From these origins in information technology, Mr. Kapaia and his team expanded progressively into civil construction, trading, infrastructure development, and ultimately into the strategic industrial sectors that define Opaia Group today: fertiliser production, automotive assembly, engineering and construction, mining, and finance.</p>

                <p>This deliberate evolution was driven by a long-term belief that Africa needed homegrown industrial champions: businesses capable of manufacturing, producing, and delivering strategic goods and services locally rather than perpetuating dependency on foreign markets.</p>

                <p>Today, Opaia Group is consolidated under Opaia Group Holding Limited (DIFC), with operations and strategic interests spanning three continents. Angola remains the Group’s industrial and operational centre of gravity, while its expanding presence across West Africa signals the next chapter of industrial ambition that has been building for more than two decades.</p>
                <p>The timeline below captures key moments in Opaia Group’s industrial and infrastructure journey, providing evidence of the Group’s evolving execution capability, growing ambition, and deepening contribution to Africa’s development.</p>

                <p>These milestones highlight Opaia Group’s continued commitment to practical, large-scale solutions that drive long-term growth and community impact.</p>
            </div>
        </div>

        <!-- Workers -->
        <div class="about-plus">
            <div class="vision">
                <h3>2014 – Water Supply Systems, 13 Municipal Headquarters, Angola</h3>
                <div class="line"></div>
                <p>Opaia Group delivered water supply infrastructure across 13 municipal headquarters in Angola, including pumping systems, treatment capacity, elevated storage tanks, and household distribution networks. These projects expanded access to potable water for communities across the country, directly improving public health and quality of life.</p>
            </div>
            <div class="vision">
                <h3>2014 – Construction, Supply and Assembly of Water Treatment Station – ETA Luanda, MINDEVP</h3>
                <div class="line"></div>
                <p>Delivery of a major water treatment facility in Luanda in collaboration with the Ministry of Urban Development and Public Works, reinforcing the capital’s water infrastructure capacity.</p>
            </div>
            <div class="vision">
                <h3>2014 – Diesel Thermal Power Station, Capopa, Malanje, Angola – MINEA</h3>
                <div class="line"></div>
                <p>Construction and commissioning of a five-unit thermal power station with approximately 3.9 MW per unit of installed generating capacity, including transformers, auxiliary services, and emergency generation systems. This project supported Angola’s energy access agenda in remote and underserved areas.</p>
            </div>
            <div class="vision">
                <h3>2014 – Photovoltaic Energy Solutions, Industrial Pole of Viana, Luanda</h3>
                <div class="line"></div>
                <p>Development of solar photovoltaic energy infrastructure for an industrial warehouse complex, including public solar lighting systems, demonstrating an early commitment to sustainable energy solutions.</p>
            </div>
            <div class="vision">
                <h3>2014 – Quiculungo Power Line, Cuanza Norte, Angola</h3>
                <div class="line"></div>
                <p>Construction of a 15 km power line with associated transformer capacity of 2.5 MVA, extending electricity access to underserved communities in Cuanza Norte Province.</p>
            </div>
            <div class="vision">
                <h3>2015 – Moxico Small Water Systems, Angola (“Water for All” Programme)</h3>
                <div class="line"></div>
                <p>Delivery of community-scale water systems across Moxico Province, incorporating submersible pumping, hydraulic treatment, elevated reservoir storage, and household distribution networks under Angola’s national water access programme.</p>
            </div>
        </div>

        <div class="about-company text-content">
            <p>From these origins in information technology, Mr. Kapaia and his team expanded progressively into civil construction, trading, infrastructure development, and ultimately into the strategic industrial sectors that define Opaia Group today: fertiliser production, automotive assembly, engineering and construction, mining, and finance.</p>
            <p>This deliberate evolution was driven by a long-term belief that Africa needed homegrown industrial champions: businesses capable of manufacturing, producing, and delivering strategic goods and services locally rather than perpetuating dependency on foreign markets.</p>
        </div>

        <div class="about-plus a-3">
            <div class="vision">
                <h3>2014 – Water Supply Systems, 13 Municipal Headquarters, Angola</h3>
                <div class="line"></div>
                <p>Opaia Group delivered water supply infrastructure across 13 municipal headquarters in Angola, including pumping systems, treatment capacity, elevated storage tanks, and household distribution networks. These projects expanded access to potable water for communities across the country, directly improving public health and quality of life.</p>
            </div>
            <div class="vision">
                <h3>2014 – Construction, Supply and Assembly of Water Treatment Station – ETA Luanda, MINDEVP</h3>
                <div class="line"></div>
                <p>Delivery of a major water treatment facility in Luanda in collaboration with the Ministry of Urban Development and Public Works, reinforcing the capital’s water infrastructure capacity.</p>
            </div>
            <div class="vision">
                <h3>2014 – Diesel Thermal Power Station, Capopa, Malanje, Angola – MINEA</h3>
                <div class="line"></div>
                <p>Construction and commissioning of a five-unit thermal power station with approximately 3.9 MW per unit of installed generating capacity, including transformers, auxiliary services, and emergency generation systems. This project supported Angola’s energy access agenda in remote and underserved areas.</p>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener("DOMContentLoaded", () => {
            const slides = document.querySelectorAll("#slides .slide");
            let currentIndex = 0;
            let timer = null;

            function showSlide(index) {
                // Remove a classe ativa de todos os slides
                slides.forEach((slide) => slide.classList.remove("ativar"));

                // Ativa o slide atual
                const currentSlide = slides[index];
                currentSlide.classList.add("ativar");

                // Obtém o tempo específico configurado em data-duration (ou 3000ms por defeito)
                const duration = parseInt(currentSlide.getAttribute("data-duration"), 10) || 3000;

                // Agenda o próximo slide
                clearTimeout(timer);
                timer = setTimeout(() => {
                    currentIndex = (currentIndex + 1) % slides.length;
                    showSlide(currentIndex);
                }, duration);
            }

            // Inicia o ciclo
            if (slides.length > 0) {
                showSlide(currentIndex);
            }
        });
    </script>
</section>
@endsection