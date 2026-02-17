<?php
// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Set JSON header for AJAX responses
header('Content-Type: text/html');

// Check if it's an AJAX request
if (isset($_SERVER['HTTP_X_REQUESTED_WITH']) && 
    strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') {
    
    // Get the tab ID from POST data
    $tabId = $_POST['tab_id'] ?? 'kalrez';
    
    // Array mapping tab IDs to their content (you can also fetch from database)
    $contentData = [
        'kalrez' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <div class="img-holder">
                        <img src="images/kalrez-img.jpg" alt="Kalrez Product">
                    </div>
                </div>
                <div class="col-md-7">
                    <h3>Kalrez®</h3>
                    <p>Kalrez® is a perfluoroelastomer and is supplied in standard O-rings or custom shapes and resists over 1800 different chemicals while offering high temperature stability up to 327c. The advanced properties of Kalrez® help maintain seal integrity, reduce maintenance and operating costs and improve safety while also providing reliable, long-term service with a wide range of aggressive industrial and electronic grade chemicals.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary"><i class="icon-tick"></i> Semiconductor Industry</a>
                        <a href="#" class="btn btn-outline-primary"><i class="icon-tick"></i> Photovoltaic Industry</a>
                        <a href="#" class="btn btn-outline-primary"><i class="icon-tick"></i> Pharmaceutical Industry</a>
                        <a href="#" class="btn btn-outline-primary"><i class="icon-tick"></i> Chemical Processing Industry</a>
                        <a href="#" class="btn btn-outline-primary"><i class="icon-tick"></i> Oil and Gas Industry</a>
                        <a href="#" class="btn btn-outline-primary"><i class="icon-tick"></i> Aircraft and Aerospace Industry</a>
                    </div>
                </div>
            </div>
        </div>',
        
        'orings' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/orings.jpg" alt="O-Rings">
                </div>
                <div class="col-md-7">
                    <h3>O-Rings</h3>
                    <p>O-rings are one of the most common sealing devices used in industry today. They are used in a wide variety of applications including hydraulic systems, pneumatic systems, automotive, aerospace, and many more.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Standard O-Rings</a>
                        <a href="#" class="btn btn-outline-primary">Custom O-Rings</a>
                        <a href="#" class="btn btn-outline-primary">Metric O-Rings</a>
                    </div>
                </div>
            </div>
        </div>',
        
        'spliced-orings' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Spliced O-Rings">
                </div>
                <div class="col-md-7">
                    <h3>Spliced O-Rings</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',
        
        'custom-molded' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>Custom Molded Shapes</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',

        'gaskets' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>Gaskets</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',

        'spring-energized' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>Spring Energized (PTFE) Seals</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',


        'extrusions' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>Extrusions</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',

        'specialty' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>Specialty Products and Services</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',

        'materials' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>Materials</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',

        'emi-shielding' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/gaskets.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>EMI / RFI Shielding</h3>
                    <p>Gaskets are mechanical seals that fill the space between two or more mating surfaces, generally to prevent leakage from or into the joined objects while under compression.</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Rubber Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">PTFE Gaskets</a>
                        <a href="#" class="btn btn-outline-primary">Custom Gaskets</a>
                    </div>
                </div>
            </div>
        </div>',
        'vacuum' => '
        <div class="data-group">
            <div class="row">
                <div class="col-md-5">
                    <img src="images/vacuum.jpg" alt="Gaskets">
                </div>
                <div class="col-md-7">
                    <h3>vacuum</h3>
                    <p>NW/KF and ISO Equipment - Including Centering Rings, O-Rings, Blankoffs, Clamps, Bellows, Hose, Caps, Elbows, Tees, Crosses, Reducers, Adaptors, Couplings, Teflon Bellows, Locking Valves, Leak Detector Bellows, Traps</p>
                    <div class="sublinks">
                        <a href="#" class="btn btn-outline-primary">Contact Us</a>
                    </div>
                </div>
            </div>
        </div>',

        // Add more tab content here...
    ];
    
    // Return the content for the requested tab
    echo $contentData[$tabId] ?? $contentData['kalrez'];
    
} else {
    // Not an AJAX request
    echo '<div class="alert alert-warning">Invalid request</div>';
}
?>